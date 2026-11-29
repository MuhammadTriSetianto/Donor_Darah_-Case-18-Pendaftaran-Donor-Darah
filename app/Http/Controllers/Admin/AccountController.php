<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AccountService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', User::class);
        $data = $request->validate(['q' => ['nullable', 'string', 'max:100'], 'status' => ['nullable', Rule::enum(AccountStatus::class)]]);
        $query = User::where('role', UserRole::User);
        $query->when($data['status'] ?? null, fn ($q, $status) => $q->where('account_status', $status));
        $query->when($data['q'] ?? null, fn ($q, $term) => $q->where(fn ($q) => $q->where('name', 'like', '%'.$term.'%')->orWhere('email', 'like', '%'.$term.'%')));

        return view('admin.accounts.index', ['users' => $query->latest()->paginate(15)->withQueryString()]);
    }

    public function show(User $user)
    {
        Gate::authorize('manage', $user);

        return view('admin.accounts.show', ['account' => $user, 'histories' => $user->statusHistories()->with('actor')->latest('id')->paginate(10)]);
    }

    public function transition(Request $request, User $user, AccountService $service)
    {
        Gate::authorize('manage', $user);
        $data = $request->validate([
            'action' => ['required', Rule::in(['approve', 'reject', 'suspend', 'reactivate'])],
            'reason' => ['required', 'string', 'min:3', 'max:500'],
            'confirmation' => ['accepted'],
        ]);
        $service->transition($request->user(), $user, $data['action'], $data['reason']);

        return back()->with('success', 'Status akun diperbarui dan sesi lama dicabut.');
    }
}
