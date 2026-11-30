<?php

namespace App\Services;

use App\Enums\StaffPermission;
use App\Models\BloodRequest;
use App\Models\User;
use App\Notifications\BloodRequestUpdated;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class BloodRequestService
{
    public function __construct(private StockService $stock) {}

    public function save(User $actor, array $fields, ?BloodRequest $ticket, ?UploadedFile $file, int $revision): BloodRequest
    {
        $path = null;
        try {
            return DB::transaction(function () use ($actor, $fields, $ticket, $file, $revision, &$path) {
                if ($ticket) {
                    $ticket = BloodRequest::lockForUpdate()->findOrFail($ticket->id);
                    abort_unless($actor->can('own', $ticket), 403);
                    $this->check($ticket->editable() && $ticket->revision === $revision, 'Tiket telah berubah. Muat ulang halaman.');
                    unset($fields['blood_center_id']);
                    $ticket->fill($fields);
                    $ticket->revision++;
                    $ticket->save();
                } else {
                    $ticket = BloodRequest::firstOrCreate(['request_number' => $fields['request_number']], $fields + ['requester_id' => $actor->id, 'status' => 'draft', 'revision' => 1]);
                    abort_unless($actor->can('own', $ticket), 403);
                    if (! $ticket->wasRecentlyCreated) {
                        return $ticket;
                    }
                }
                if ($file) {
                    $path = $file->store('request-documents', 'local');
                    if (! $path) {
                        throw ValidationException::withMessages(['document' => 'Penyimpanan dokumen gagal. Silakan ulangi.']);
                    }
                    $ticket->documents()->create(['private_path' => $path, 'mime_type' => $file->getMimeType(), 'size' => $file->getSize(), 'uploaded_by' => $actor->id, 'verification_status' => 'draft']);
                }
                $ticket->events()->create(['actor_id' => $actor->id, 'status' => $ticket->status, 'created_at' => now()]);

                return $ticket;
            });
        } catch (Throwable $exception) {
            if ($path) {
                Storage::disk('local')->delete($path);
            }
            throw $exception;
        }
    }

    public function transition(User $actor, BloodRequest $ticket, array $data, bool $staff): void
    {
        DB::transaction(function () use ($actor, $ticket, $data, $staff) {
            $ticket = BloodRequest::lockForUpdate()->findOrFail($ticket->id);
            abort_unless($actor->can($staff ? 'review' : 'own', $ticket), 403);
            $next = $data['status'];
            if ($staff) {
                abort_if($next === 'pending_verification', 403);
            } else {
                abort_unless($next === 'pending_verification' || ($next === 'cancelled' && in_array($ticket->status, ['draft', 'pending_verification', 'needs_revision'], true)), 403);
            }
            $this->check($ticket->revision === (int) $data['revision'] && in_array($next, BloodRequest::NEXT[$ticket->status] ?? [], true), 'Tiket telah berubah atau tindakan tidak tersedia.');
            $doc = $ticket->documents()->latest('id')->first();
            if ($next === 'pending_verification') {
                $this->check($doc && $doc->verification_status === 'draft', 'Unggah dokumen baru untuk verifikasi.');
                $this->check($ticket->center->is_active && $ticket->hospital->is_active && $ticket->component->is_active, 'Fasilitas dan komponen harus aktif.');
                $doc->update(['verification_status' => 'pending']);
            }
            if (in_array($next, ['verified', 'needs_revision', 'rejected'], true)) {
                $this->check($doc && $doc->verification_status === 'pending', 'Dokumen terbaru perlu diverifikasi.');
                $doc->update(['verification_status' => $next, 'verified_by' => $actor->id, 'verified_at' => now()]);
                if ($next === 'verified') {
                    $ticket->verified_urgency = $data['verified_urgency'];
                    $ticket->verified_by = $actor->id;
                    $ticket->verified_at = now();
                }
            }
            if ($next === 'processing') {
                $this->stock->allocate($actor, $ticket, 'reserve');
            }
            if ($next === 'ready_for_pickup') {
                abort_unless($actor->hasCenterPermission($ticket->blood_center_id, StaffPermission::ManageInventory), 403);
                $this->check(DB::table('stock_allocations')->where('blood_request_id', $ticket->id)->where('status', 'reserved')->where('quantity', $ticket->quantity)->exists(), 'Reservasi penuh diperlukan.');
            }
            if ($next === 'fulfilled') {
                $this->stock->allocate($actor, $ticket, 'handover');
                $ticket->fulfilled_at = now();
            }
            if (in_array($next, ['expired', 'cancelled'], true) && in_array($ticket->status, ['processing', 'ready_for_pickup'], true)) {
                $this->stock->allocate($actor, $ticket, 'release');
            }
            $ticket->status = $next;
            $ticket->revision++;
            $ticket->save();
            $ticket->events()->create(['actor_id' => $actor->id, 'status' => $next, 'reason' => $data['reason'] ?? null, 'created_at' => now()]);
            $ticket->requester->notify(new BloodRequestUpdated($ticket));
        }, 3);
    }

    private function check(bool $valid, string $message): void
    {
        if (! $valid) {
            throw ValidationException::withMessages(['ticket' => $message]);
        }
    }
}
