{{--
    File: resources/views/components/form/input.blade.php
    View: components.form.input
    Fungsi: Input reusable dengan label, petunjuk, dan pesan validasi.
--}}
@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null, 'required' => false])
@php
    $id = $attributes->get('id', str_replace(['[', ']', '.'], '-', $name));
    $errorKey = trim(str_replace(['[', ']'], ['.', ''], $name), '.');
    $hasError = $errors->has($errorKey);
    $descriptions = trim(($hint ? $id.'-hint ' : '').($hasError ? $id.'-error' : ''));
    $safeValue = in_array($type, ['password', 'file'], true) ? null : old($errorKey, $value);
@endphp
<div class="space-y-2">
    <label for="{{ $id }}" class="block text-sm font-semibold text-slate-800">{{ $label }} @if ($required)<span class="text-primary">(wajib)</span>@endif</label>
    @if ($hint)<p id="{{ $id }}-hint" class="text-sm text-slate-600">{{ $hint }}</p>@endif
    <input {{ $attributes->except('id')->class(['form-control', 'border-primary' => $hasError]) }}
        id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" @if ($safeValue !== null) value="{{ $safeValue }}" @endif
        @required($required) @if ($hasError) aria-invalid="true" @endif @if ($descriptions) aria-describedby="{{ $descriptions }}" @endif>
    @error($errorKey)<p id="{{ $id }}-error" class="text-sm text-primary" role="alert">{{ $message }}</p>@enderror
</div>
