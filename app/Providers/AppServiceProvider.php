<?php

namespace App\Providers;

use App\Enums\AccountStatus;
use App\Enums\MasterResource;
use App\Enums\StaffPermission;
use App\Enums\UserRole;
use App\Models\BloodCenter;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        RateLimiter::for('registration', fn (Request $request) => Limit::perMinute(5)->by($request->ip()));
        RateLimiter::for('login', fn (Request $request) => Limit::perMinute(30)->by($request->ip()));
        foreach (['manage-master', 'manage-staff', 'view-audit'] as $ability) {
            Gate::define($ability, fn (User $user) => $user->isApprovedAdmin());
        }
        foreach (StaffPermission::cases() as $permission) {
            Gate::define($permission->value, fn (User $user, BloodCenter $center) => $user->hasCenterPermission($center->id, $permission));
        }
        // No global Super Admin override: clinical/profile policies remain independent.
        View::composer(['layouts.user', 'layouts.internal'], function ($view) {
            $user = auth()->user();
            $items = [];
            if ($user?->account_status === AccountStatus::Approved) {
                $items = match ($user->role) {
                    UserRole::User => [
                        ['route' => 'user.dashboard', 'label' => 'Beranda saya'],
                        ['route' => 'user.schedules', 'label' => 'Jadwal donor'],
                        ['route' => 'user.bookings.index', 'label' => 'Pendaftaran saya'],
                        ['route' => 'user.donations', 'label' => 'Riwayat donor'],
                        ['route' => 'inventory.summary', 'label' => 'Stok darah'],
                        ['route' => 'user.requests.index', 'label' => 'Permintaan darah'],
                        ['route' => 'user.notifications', 'label' => 'Notifikasi'],
                        ['route' => 'user.profile.edit', 'label' => 'Profil saya'],
                    ],
                    UserRole::MedicalStaff => [['route' => 'staff.dashboard', 'label' => 'Penugasan UTD']],
                    UserRole::SuperAdmin => [
                        ['route' => 'admin.dashboard', 'label' => 'Ringkasan'],
                        ['route' => 'admin.users.index', 'label' => 'Verifikasi pengguna'],
                        ['route' => 'admin.staff.index', 'label' => 'Petugas & penugasan'],
                    ],
                };
                if ($user->role === UserRole::SuperAdmin) {
                    foreach (MasterResource::cases() as $resource) {
                        $items[] = ['route' => 'admin.master.index', 'params' => ['resource' => $resource->value], 'label' => $resource->label()];
                    }
                    $items[] = ['route' => 'admin.audit.index', 'label' => 'Audit aktivitas'];
                }
                $items[] = ['route' => 'account.security', 'label' => 'Keamanan akun'];
            }
            $view->with('navigation', $items);
        });
    }
}
