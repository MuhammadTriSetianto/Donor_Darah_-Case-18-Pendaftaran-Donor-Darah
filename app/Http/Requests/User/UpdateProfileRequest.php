<?php

namespace App\Http\Requests\User;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === UserRole::User && $this->user()->account_status === AccountStatus::Approved;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:32', 'regex:/^[0-9+() .-]+$/'],
            'region_id' => ['nullable', 'integer', Rule::exists('regions', 'id')->where('is_active', true)],
            'blood_group' => ['nullable', Rule::in(['A', 'B', 'AB', 'O', 'unknown'])],
            'rhesus' => ['nullable', Rule::in(['positive', 'negative', 'unknown'])],
            'self_reported_last_donation_at' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:'.now('Asia/Jakarta')->toDateString()],
        ];
    }
}
