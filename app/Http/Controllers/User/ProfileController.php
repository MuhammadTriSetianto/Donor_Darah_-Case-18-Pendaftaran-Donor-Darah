<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UpdateProfileRequest;
use App\Models\Region;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $profile = $request->user()->donorProfile ?? $request->user()->donorProfile()->make();
        Gate::authorize('view', $profile);

        return view('user.profile', [
            'user' => $request->user(), 'profile' => $profile,
            'regions' => Region::active()->orderBy('name')->pluck('name', 'id'),
        ]);
    }

    public function update(UpdateProfileRequest $request, AuditService $audit)
    {
        DB::transaction(function () use ($request, $audit) {
            $user = User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
            $profile = $user->donorProfile()->firstOrCreate();
            Gate::authorize('update', $profile);
            $user->update($request->safe()->only(['name', 'phone']));
            $profile->update($request->safe()->only(['region_id', 'blood_group', 'rhesus', 'self_reported_last_donation_at']));
            $audit->record($user, 'profile.updated', $profile);
        });

        return back()->with('success', 'Profil disimpan. Isian golongan darah tetap berstatus laporan pribadi.');
    }
}
