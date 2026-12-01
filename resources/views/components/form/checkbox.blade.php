{{--
    File: resources/views/components/form/checkbox.blade.php
    View: components.form.checkbox
    Fungsi: Checkbox dengan label, konfirmasi wajib, dan pesan validasi.
--}}
@props(['name', 'label', 'value' => '1', 'checked' => false, 'required' => false])
@php $id = $attributes->get('id', $name); @endphp
<div>
    <label for="{{ $id }}" class="flex min-h-11 cursor-pointer items-start gap-3 rounded-lg py-2 text-sm leading-6">
        <input {{ $attributes->except('id')->class(['mt-1 size-5 shrink-0 rounded border-slate-300 accent-primary']) }}
            id="{{ $id }}" name="{{ $name }}" type="checkbox" value="{{ $value }}" @checked($checked) @required($required)
            @error($name) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror>
        <span>{{ $label }}</span>
    </label>
    @error($name)<p id="{{ $id }}-error" class="text-sm text-primary">{{ $message }}</p>@enderror
</div>
