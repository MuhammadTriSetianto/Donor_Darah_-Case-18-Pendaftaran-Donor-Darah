<?php

namespace App\Http\Middleware;

use App\Enums\AccountStatus;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureValidAccountSession
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user()->refresh();
        if ($user->account_status === AccountStatus::Suspended
            || (int) $request->session()->get('auth_version', -1) !== $user->session_version) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('warning', 'Sesi berakhir atau akses akun berubah. Silakan masuk kembali.');
        }

        $response = $next($request);
        $response->headers->set('Cache-Control', 'no-store, private');
        $response->headers->set('Pragma', 'no-cache');

        return $response;
    }
}
