<?php

namespace App\Services;

use App\Models\DonorProfile;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DonorBloodGroupFilter
{
    public const OPTIONS = ['A' => 'A', 'B' => 'B', 'AB' => 'AB', 'O' => 'O', 'unknown' => 'Belum diketahui'];

    public static function summary(?DonorProfile $profile): array
    {
        $verified = $profile?->verified_blood_group;
        $group = in_array($verified, ['A', 'B', 'AB', 'O'], true) ? $verified : $profile?->blood_group;
        $group = in_array($group, ['A', 'B', 'AB', 'O'], true) ? $group : 'unknown';

        return ['group' => $group, 'source' => $group === 'unknown' ? 'Belum tersedia' : ($group === $verified ? 'Terverifikasi' : 'Isian pengguna')];
    }

    // Caller must scope registrations to an authorized UTD/schedule before filtering.
    public function apply($query, Request $request): void
    {
        $data = $request->validate(['blood_group' => ['nullable', Rule::in(array_keys(self::OPTIONS))]]);
        $group = $data['blood_group'] ?? null;
        if (! $group) {
            return;
        }
        // Encrypted attributes cannot be compared in SQL. Decrypt only scoped ABO fields.
        $profiles = DonorProfile::whereIn('user_id', (clone $query)->select('user_id'))
            ->select(['id', 'user_id', 'blood_group', 'verified_blood_group'])->cursor();
        $ids = [];
        foreach ($profiles as $profile) {
            $matches = self::summary($profile)['group'] === $group;
            if ($group === 'unknown' ? ! $matches : $matches) {
                $ids[] = $profile->user_id;
            }
        }
        // NOT IN also includes registrations with no profile at all.
        if ($group === 'unknown') {
            $query->whereNotIn('user_id', $ids);
        } else {
            $query->whereIn('user_id', $ids);
        }
    }
}
