{{--
    File: resources/views/components/form/select.blade.php
    View: components.form.select
    Fungsi: Pilihan dropdown dengan label dan pesan validasi.
--}}
@props(['name', 'label', 'options' => [], 'value' => null, 'required' => false, 'placeholder' => 'Pilih salah satu'])
@php
    $id = $attributes->get('id', $name);
    $hasError = $errors->has($name);
@endphp
<div class="space-y-2">
    <label for="{{ $id }}" class="block text-sm font-semibold text-slate-800">{{ $label }} @if ($required)<span class="text-primary">(wajib)</span>@endif</label>
    <div class="relative">
        <select {{ $attributes->except('id')->class(['form-control appearance-none pr-11', 'border-primary' => $hasError]) }}
            id="{{ $id }}" name="{{ $name }}" @required($required) @if ($hasError) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif>
            <option value="">{{ $placeholder }}</option>
            @foreach ($options as $key => $text)<option value="{{ $key }}" @selected((string) old($name, $value) === (string) $key)>{{ $text }}</option>@endforeach
        </select>
        <svg aria-hidden="true" viewBox="0 0 20 20" fill="none" stroke="currentColor" class="pointer-events-none absolute right-4 top-4 size-5"><path d="m5 7 5 5 5-5" /></svg>
    </div>
    @error($name)<p id="{{ $id }}-error" class="text-sm text-primary" role="alert">{{ $message }}</p>@enderror
</div>
