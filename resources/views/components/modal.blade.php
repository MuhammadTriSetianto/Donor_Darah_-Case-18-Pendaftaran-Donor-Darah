{{--
    File: resources/views/components/modal.blade.php
    View: components.modal
    Fungsi: Dialog modal reusable; interaksi di resources/js/app.js dan gaya di resources/css/workspace.css.
--}}
@props(['id', 'title', 'description' => null])
<dialog id="{{ $id }}" class="app-modal" data-modal aria-labelledby="{{ $id }}-title">
    <div class="app-modal__panel">
        <div class="flex items-start justify-between gap-4">
            <h2 id="{{ $id }}-title" class="text-xl font-bold text-slate-950">{{ $title }}</h2>
            <button type="button" class="app-modal__close" data-modal-close aria-label="Tutup detail">×</button>
        </div>
        <div class="mt-5">@isset($description)<p class="mb-4 text-sm text-slate-600">{{ $description }}</p>@endisset{{ $slot }}</div>
    </div>
</dialog>
