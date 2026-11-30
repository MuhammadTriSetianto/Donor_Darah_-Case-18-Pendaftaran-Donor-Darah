<?php

namespace App\Services;

use App\Enums\StaffPermission;
use App\Models\BloodCenter;
use App\Models\BloodComponent;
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
            if ($balance < 0 || $balance > 4294967295) {
                throw ValidationException::withMessages(['quantity' => 'Jumlah mutasi melampaui batas saldo tersedia.']);
            }
            $stock->available_quantity = $balance;
            $stock->last_updated_at = now();
            $stock->save();

            return StockMovement::create($details + ['blood_stock_id' => $stock->id, 'idempotency_key' => $key, 'occurred_at' => $stock->last_updated_at]);
        }, 3);
    }
}
