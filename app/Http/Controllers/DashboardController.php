<?php

namespace App\Http\Controllers;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        if ($request->user()->account_status !== AccountStatus::Approved) {
            return redirect()->route('account.status');
        }

        return match ($request->user()->role) {
            UserRole::MedicalStaff => redirect()->route('staff.dashboard'),
            UserRole::SuperAdmin => redirect()->route('admin.dashboard'),
            UserRole::User => view('user.dashboard'),
        };
    }

    public function status(Request $request)
    {
        if ($request->user()->account_status === AccountStatus::Approved) {
            return redirect()->route('user.dashboard');
        }

        return view('auth.status', ['user' => $request->user()]);
    }

    public function admin()
    {
        return view('admin.dashboard', [
            'pendingCount' => User::where('role', UserRole::User)->where('account_status', AccountStatus::Pending)->count(),
            'staffCount' => User::where('role', UserRole::MedicalStaff)->count(),
        ]);
    }
}
