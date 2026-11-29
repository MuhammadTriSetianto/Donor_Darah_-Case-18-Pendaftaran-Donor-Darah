<?php

namespace App\Http\Requests\Admin;

use App\Enums\StaffPermission;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isApprovedAdmin();
    }

    public function rules(): array
    {
        $sensitive = array_intersect(array_filter((array) $this->input('permissions', []), 'is_string'), [
            StaffPermission::ReviewScreenings->value, StaffPermission::PerformExaminations->value,
            StaffPermission::RecordDonations->value, StaffPermission::ValidateReadyStock->value,
        ]);

        return [
            'blood_center_id' => ['required', 'integer', Rule::exists('blood_centers', 'id')->where('is_active', true)],
            'active_from' => ['required', 'date_format:Y-m-d'],
            'active_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:active_from'],
            'permissions' => ['required', 'array', 'min:1', 'max:8'],
            'permissions.*' => ['required', 'string', 'distinct', Rule::enum(StaffPermission::class)],
            'authority_confirmation' => $sensitive ? ['required', 'accepted'] : ['nullable', 'boolean'],
            'reason' => ['required', 'string', 'min:3', 'max:500'],
        ];
    }
}
