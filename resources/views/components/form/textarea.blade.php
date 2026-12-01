{{--
    File: resources/views/components/form/textarea.blade.php
    View: components.form.textarea
    Fungsi: Input teks beberapa baris dengan label dan validasi.
--}}
@props(['name', 'label', 'value' => null, 'required' => false])
@php $id = $attributes->get('id', $name); @endphp
<div class="space-y-2">
    <label for="{{ $id }}" class="block text-sm font-semibold">{{ $label }} @if ($required)<span class="text-primary">(wajib)</span>@endif</label>
    <textarea {{ $attributes->except('id')->merge(['rows' => 4])->class(['form-control', 'border-primary' => $errors->has($name)]) }}
        id="{{ $id }}" name="{{ $name }}" @required($required)
        @error($name) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror>{{ old($name, $value) }}</textarea>
    @error($name)<p id="{{ $id }}-error" class="text-sm text-primary" role="alert">{{ $message }}</p>@enderror
</div>
