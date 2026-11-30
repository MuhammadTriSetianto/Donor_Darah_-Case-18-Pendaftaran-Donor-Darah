<?php

namespace App\Services;

use App\Enums\StaffPermission;
use App\Models\BloodCenter;
use App\Models\BloodComponent;
use App\Models\BloodRequest;
use App\Models\BloodStock;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StockService
{
    public function record(User $actor, BloodCenter $center, array $input): StockMovement
    {
        abort_unless($actor->hasCenterPermission($center->id, StaffPermission::ManageInventory), 403);
        $data = Validator::make($input, [
            'blood_component_id' => 'required|integer|min:1',
            'blood_group' => ['required', Rule::in(array_keys(BloodStock::GROUPS))],
            'rhesus' => ['required', Rule::in(array_keys(BloodStock::RHESUS))],
            'movement_type' => ['required', Rule::in(array_keys(StockMovement::TYPES))],
            'quantity' => 'required|integer|between:1,2147483647', 'reason' => 'required|string|max:255',
            'reference' => 'required|string|max:100', 'idempotency_key' => 'required|uuid',
            'ready_confirmed' => in_array($input['movement_type'] ?? null, ['receipt', 'increase'], true) ? 'required|accepted' : 'exclude',
        ])->validate();

        return DB::transaction(function () use ($data, $center, $actor) {
            // Serialize first receipts as well as updates when the balance row does not yet exist.
            BloodCenter::lockForUpdate()->findOrFail($center->id);
            abort_unless($actor->hasCenterPermission($center->id, StaffPermission::ManageInventory), 403);
            $positive = $data['movement_type'] !== 'decrease';
            if ($positive) {
                abort_unless($actor->hasCenterPermission($center->id, StaffPermission::ValidateReadyStock), 403);
            }
            $identity = ['blood_center_id' => $center->id, 'blood_component_id' => (int) $data['blood_component_id'],
                'blood_group' => $data['blood_group'], 'rhesus' => $data['rhesus']];
            $delta = ($positive ? 1 : -1) * (int) $data['quantity'];
            $details = ['actor_id' => $actor->id, 'movement_type' => $data['movement_type'], 'available_delta' => $delta,
                'reference' => $data['reference'], 'reason' => $data['reason']];
            $key = hash('sha256', $center->id.'|'.strtolower($data['idempotency_key']));
            $existing = StockMovement::where('idempotency_key', $key)->first();
            if ($existing) {
                if ($existing->only(array_keys($details)) !== $details || $existing->stock->only(array_keys($identity)) !== $identity) {
                    throw ValidationException::withMessages(['idempotency_key' => 'Formulir sudah digunakan. Buka kembali halaman untuk mencatat mutasi baru.']);
                }

                return $existing;
            }
            $component = BloodComponent::whereKey($identity['blood_component_id'])->sharedLock()->first();
            if (! $component || ($positive && ! $component->is_active)) {
                throw ValidationException::withMessages(['blood_component_id' => 'Pilih komponen yang tersedia untuk mutasi ini.']);
            }
            $stock = BloodStock::where($identity)->lockForUpdate()->first() ?? new BloodStock($identity);
            $balance = (int) $stock->available_quantity + $delta;
            if ($balance < 0 || $balance + (int) $stock->reserved_quantity > 4294967295) {
                throw ValidationException::withMessages(['quantity' => 'Jumlah mutasi melampaui batas saldo tersedia.']);
            }
            $stock->available_quantity = $balance;
            $stock->last_updated_at = now();
            $stock->save();

            return StockMovement::create($details + ['blood_stock_id' => $stock->id, 'idempotency_key' => $key, 'occurred_at' => $stock->last_updated_at]);
        }, 3);
    }

    public function allocate(User $actor, BloodRequest $ticket, string $operation): void
    {
        // The request transition and its ledger entry must share the same locked ticket and transaction.
        if (DB::transactionLevel() < 1) {
            throw new \LogicException('Alokasi memerlukan transaksi tiket.');
        }
        abort_unless($actor->hasCenterPermission($ticket->blood_center_id, StaffPermission::ManageInventory), 403);
        BloodCenter::lockForUpdate()->findOrFail($ticket->blood_center_id);
        $allocation = DB::table('stock_allocations')->where('blood_request_id', $ticket->id)->lockForUpdate()->first();
        $quantity = $ticket->quantity;
        if ($operation === 'reserve') {
            $stock = BloodStock::where($ticket->only(['blood_center_id', 'blood_component_id', 'blood_group', 'rhesus']))
                ->whereHas('component', fn ($q) => $q->where('is_active', true))->lockForUpdate()->first();
            if ($ticket->status !== 'verified' || $allocation || ! $stock || $stock->available_quantity < $quantity) {
                throw ValidationException::withMessages(['stock' => 'Reservasi memerlukan tiket terverifikasi dan saldo yang mencukupi seluruh jumlah tiket.']);
            }
            $allocationId = DB::table('stock_allocations')->insertGetId(['blood_request_id' => $ticket->id, 'blood_stock_id' => $stock->id, 'quantity' => $quantity, 'status' => 'reserved', 'reserved_by' => $actor->id, 'reserved_at' => now()]);
            $available = -$quantity;
            $reserved = $quantity;
        } else {
            if (! $allocation || $allocation->status !== 'reserved' || $allocation->quantity !== $quantity ||
                ! in_array($operation, ['release', 'handover'], true) || ($operation === 'handover' && $ticket->status !== 'ready_for_pickup')) {
                throw ValidationException::withMessages(['stock' => 'Reservasi aktif untuk seluruh kebutuhan diperlukan.']);
            }
            $stock = BloodStock::lockForUpdate()->findOrFail($allocation->blood_stock_id);
            if ($stock->reserved_quantity < $quantity) {
                throw ValidationException::withMessages(['stock' => 'Saldo reservasi tidak mencukupi.']);
            }
            $allocationId = $allocation->id;
            $release = $operation === 'release';
            DB::table('stock_allocations')->where('id', $allocationId)->update(['status' => $release ? 'released' : 'handed_over', ($release ? 'released_at' : 'handed_over_at') => now()]);
            $available = $release ? $quantity : 0;
            $reserved = -$quantity;
        }
        $stock->available_quantity += $available;
        $stock->reserved_quantity += $reserved;
        $stock->last_updated_at = now();
        $stock->save();
        StockMovement::create(['blood_stock_id' => $stock->id, 'stock_allocation_id' => $allocationId, 'actor_id' => $actor->id, 'movement_type' => $operation, 'available_delta' => $available, 'reserved_delta' => $reserved, 'reason' => StockMovement::LABELS[$operation], 'reference' => $ticket->request_number, 'idempotency_key' => hash('sha256', 'allocation|'.$ticket->id.'|'.$operation), 'occurred_at' => now()]);
    }
}
