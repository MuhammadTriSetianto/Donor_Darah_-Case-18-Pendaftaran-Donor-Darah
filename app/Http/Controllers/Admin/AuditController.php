<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Gate;

class AuditController extends Controller
{
    public function __invoke()
    {
        Gate::authorize('view-audit');

        return view('admin.audit', ['logs' => AuditLog::with('actor')->latest('id')->paginate(20)]);
    }
}
