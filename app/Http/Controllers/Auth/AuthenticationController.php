<?php

namespace App\Http\Controllers\Auth;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class AuthenticationController extends Controller
{
    public function register(RegisterRequest $request, AuditService $audit)
    {
        $user = DB::transaction(function () use ($request, $audit) {
            $user = new User($request->safe()->only(['name', 'email', 'password']));
            $user->role = UserRole::User;
            $user->account_status = AccountStatus::Pending;
            $user->save();
            $user->donorProfile()->create();
            $audit->record($user, 'account.registered', $user, ['privacy_notice_version' => '2026-11-29']);

            return $user->refresh();
        });
        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->put('auth_version', $user->session_version);

        return redirect()->route('account.status')->with('success', 'Akun berhasil dibuat. Tunggu verifikasi administrator.');
    }

    public function login(LoginRequest $request)
    {
        $request->ensureNotThrottled();
        if (! Auth::attempt($request->safe()->only(['email', 'password']))) {
            RateLimiter::hit($request->throttleKey(), 60);
            throw ValidationException::withMessages(['email' => 'Email atau kata sandi tidak sesuai.']);
        }
        if ($request->user()->account_status === AccountStatus::Suspended) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            RateLimiter::hit($request->throttleKey(), 60);
            throw ValidationException::withMessages(['email' => 'Akun dibekukan. Hubungi administrator layanan.']);
        }
        RateLimiter::clear($request->throttleKey());
        $request->session()->regenerate();
        $request->session()->put('auth_version', $request->user()->session_version);

        return redirect()->route('user.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar.');
    }
}
