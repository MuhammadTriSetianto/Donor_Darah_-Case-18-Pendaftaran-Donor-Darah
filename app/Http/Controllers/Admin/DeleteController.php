<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MasterResource;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class DeleteController extends Controller
{
    public function master(Request $request, string $resource, int $record, AuditService $audit)
    {
        Gate::authorize('manage-master');
        abort_unless(in_array($resource, ['regions', 'blood-centers'], true), 404);
        $request->validate(['confirmation' => ['accepted']]);
        $this->remove(function () use ($request, $resource, $record, $audit) {
            $item = MasterResource::from($resource)->model()::whereKey($record)->lockForUpdate()->firstOrFail();
            $audit->record($request->user(), 'master.deleted', $item);
            $item->delete();
        });

        return redirect()->route('admin.master.index', $resource)->with('success', 'Data berhasil dihapus.');
    }

    public function user(Request $request, User $user, AuditService $audit)
    {
        Gate::authorize('manage', $user);
        abort_unless($user->role === UserRole::User && $user->id !== $request->user()->id, 403);
        $request->validate(['confirmation' => ['accepted']]);
        $this->remove(function () use ($request, $user, $audit) {
            $account = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $audit->record($request->user(), 'account.deleted', $account);
            $account->delete();
            DB::table('sessions')->where('user_id', $account->id)->delete();
            DB::table('password_reset_tokens')->where('email', $account->email)->delete();
            $account->notifications()->delete();
        });

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil dihapus.');
    }

    private function remove(callable $action): void
    {
        try {
            DB::transaction($action);
        } catch (QueryException $exception) {
            if (in_array((int) ($exception->errorInfo[1] ?? 0), [1451, 19], true)) {
                throw ValidationException::withMessages(['confirmation' => 'Data masih digunakan oleh tabel lain dan tidak dapat dihapus. Gunakan arsip atau pembekuan akun untuk mempertahankan riwayat.']);
            }
            throw $exception;
        }
    }
}
