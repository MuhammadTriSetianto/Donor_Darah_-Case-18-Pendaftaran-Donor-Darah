<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Rules\PasswordBytes;
use App\Services\AccountService;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class PasswordController extends Controller
{
    public function update(Request $request, AccountService $accounts, AuditService $audit)
    {
        $data = $request->validate([
            'current_password' => ['required', 'string', 'current_password:web'],
            'password' => ['required', 'string', 'confirmed', Password::min(12)->letters()->numbers(), new PasswordBytes],
        ]);
        $version = DB::transaction(function () use ($request, $data, $accounts, $audit) {
            $user = User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
            if (! Hash::check($data['current_password'], $user->password)) {
                throw ValidationException::withMessages(['current_password' => 'Kata sandi telah berubah. Masukkan kata sandi terbaru.']);
            }
            $user->password = $data['password'];
            $accounts->revokeSessions($user);
            $user->save();
            $audit->record($user, 'account.password_changed', $user);

            return $user->session_version;
        });
        $request->session()->regenerate();
        $request->session()->put('auth_version', $version);

        return back()->with('success', 'Kata sandi diperbarui. Sesi lain telah dicabut.');
    }
}
