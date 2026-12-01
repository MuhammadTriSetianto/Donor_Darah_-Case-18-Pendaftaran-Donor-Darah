{{-- File: resources/views/admin/media.blade.php | Fungsi: Super Admin menambah dan menghapus media dashboard. --}}
@extends('layouts.internal')
@section('title', 'Media dashboard')
@section('heading', 'Media dashboard')
@section('content')
<x-button :href="route('admin.dashboard')" variant="secondary" class="mb-4">Kembali ke dashboard</x-button>
<x-card>
    <h2 class="mb-4 text-xl font-bold">Tambah media</h2>
    <p class="mb-4 text-sm text-slate-600">Pilih satu: unggah gambar JPG, PNG, atau WebP (maksimal 5 MB), atau masukkan link video YouTube. Enam media terbaru tampil di dashboard semua role.</p>
    <form action="{{ route('admin.media.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4" data-prevent-double-submit>
        @csrf
        <x-form.input name="title" label="Judul / deskripsi gambar" maxlength="150" :required="true" />
        <x-form.input name="image" type="file" label="Gambar" accept="image/jpeg,image/png,image/webp" />
        <x-form.input name="youtube_url" type="url" label="Atau link video YouTube" placeholder="https://www.youtube.com/watch?v=..." />
        <x-button type="submit">Publikasikan media</x-button>
    </form>
</x-card>
<div class="my-6 space-y-3">
@forelse ($items as $item)
    <x-card><div class="flex flex-wrap items-center justify-between gap-3"><div><h2 class="font-semibold">{{ $item->title }}</h2><p class="text-sm text-slate-600">{{ $item->image_path ? 'Gambar' : 'Video YouTube' }}</p></div><x-delete-action :action="route('admin.media.destroy', $item)" :id="'media-'.$item->id" :name="$item->title" /></div></x-card>
@empty
    <x-feedback.empty-state title="Belum ada media dashboard" />
@endforelse
</div>
{{ $items->links() }}
@endsection
