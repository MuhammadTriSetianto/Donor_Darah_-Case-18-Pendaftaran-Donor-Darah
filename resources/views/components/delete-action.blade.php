{{--
    File: resources/views/components/delete-action.blade.php
    View: components.delete-action
    Fungsi: Tombol hapus dan modal konfirmasi penghapusan.
--}}
@props(['action', 'id', 'name'])
<x-button type="button" variant="secondary" data-modal-open="delete-{{ $id }}">Hapus</x-button>
<x-modal id="delete-{{ $id }}" title="Konfirmasi hapus">
    <p class="mb-4">Hapus {{ $name }} secara permanen? Data yang masih memiliki relasi tidak dapat dihapus.</p>
    <form method="POST" action="{{ $action }}" class="space-y-4" data-prevent-double-submit>
        @csrf @method('DELETE')
        <x-form.checkbox name="confirmation" :id="'confirm-delete-'.$id" label="Saya memahami dan mengonfirmasi penghapusan." :required="true" />
        <div class="flex gap-3"><x-button type="submit">Hapus data</x-button><x-button type="button" variant="secondary" data-modal-close>Batal</x-button></div>
    </form>
</x-modal>
