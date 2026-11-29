<?php

namespace App\Http\Middleware;

use App\Enums\AccountStatus;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApprovedAccount
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()->account_status !== AccountStatus::Approved) {
            return redirect()->route('account.status');
        }

        return $next($request);
    }
}
