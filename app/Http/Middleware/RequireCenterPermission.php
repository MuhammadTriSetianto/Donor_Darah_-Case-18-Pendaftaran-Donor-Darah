<?php

namespace App\Http\Middleware;

use App\Enums\StaffPermission;
use App\Models\BloodCenter;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireCenterPermission
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $center = $request->route('bloodCenter');
        abort_unless($center instanceof BloodCenter, 403);
        abort_unless($request->user()->hasCenterPermission($center->id, StaffPermission::from($permission)), 403);

        return $next($request);
    }
}
