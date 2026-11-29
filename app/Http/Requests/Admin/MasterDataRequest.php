<?php

namespace App\Http\Requests\Admin;

use App\Enums\MasterResource;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MasterDataRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isApprovedAdmin();
    }

    public function rules(): array
    {
        $resource = MasterResource::from($this->route('resource'));
        $table = (new ($resource->model()))->getTable();
        $rules = [
            'code' => ['required', 'string', 'max:32', 'regex:/^[A-Za-z0-9._-]+$/', Rule::unique($table)->ignore($this->route('record'))],
            'name' => ['required', 'string', 'max:150'],
            'is_active' => ['required', 'boolean'],
        ];
        if ($resource === MasterResource::Regions) {
            $rules['parent_id'] = ['nullable', 'integer', Rule::exists('regions', 'id')->where('is_active', true)];
        }
        if ($resource->isFacility()) {
            $rules['region_id'] = ['required', 'integer', Rule::exists('regions', 'id')->where('is_active', true)];
            $rules['address'] = ['required', 'string', 'max:1000'];
            $rules['contact'] = ['nullable', 'string', 'max:150'];
        }

        return $rules;
    }
}
