{{--
    File: resources/views/components/feedback/errors.blade.php
    View: components.feedback.errors
    Fungsi: Ringkasan kesalahan validasi formulir.
--}}
@if ($errors->any())
    <x-feedback.alert tone="danger" title="Periksa kembali isian Anda" class="mb-6">
        <ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </x-feedback.alert>
@endif
