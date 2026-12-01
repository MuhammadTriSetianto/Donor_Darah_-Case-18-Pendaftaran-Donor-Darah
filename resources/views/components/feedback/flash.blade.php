{{--
    File: resources/views/components/feedback/flash.blade.php
    View: components.feedback.flash
    Fungsi: Pesan sementara dari session.
--}}
@foreach (['success', 'warning', 'danger', 'info'] as $tone)
    @if (session()->has($tone))
        <x-feedback.alert :tone="$tone" class="mb-6">{{ session($tone) }}</x-feedback.alert>
    @endif
@endforeach
