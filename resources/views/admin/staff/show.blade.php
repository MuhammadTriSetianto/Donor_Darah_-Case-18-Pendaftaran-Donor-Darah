{{--
    File: resources/views/admin/staff/show.blade.php
    View: admin.staff.show
    Fungsi: Detail petugas, pengaturan izin dan penugasan UTD, serta riwayat.
--}}
@extends('layouts.internal')
@section('title', 'Kelola petugas')
@section('heading', $staff->name)
@section('content')
<div class="space-y-6">
    <x-card>
        <div class="mb-5 flex flex-wrap items-center justify-between gap-4"><div><p class="mb-2 text-slate-600">{{ $staff->email }}</p><x-account-status :status="$staff->account_status" /></div><x-button :href="route('admin.users.show', $staff)" variant="secondary">Kelola status akun</x-button></div>
        <form method="POST" action="{{ route('admin.staff.update', $staff) }}" data-prevent-double-submit class="max-w-2xl space-y-4">
            @csrf @method('PUT')
            <x-form.input name="name" label="Nama petugas" :value="$staff->name" :required="true" />
            <x-form.input name="phone" label="Nomor kontak" type="tel" :value="$staff->phone" />
            <x-button type="submit" variant="secondary">Simpan identitas</x-button>
        </form>
    </x-card>
    <x-card>
        <h2 class="mb-3 text-xl font-bold">Tetapkan / perbarui penugasan</h2>
        <p class="mb-6 text-sm leading-6 text-slate-600">Memilih UTD yang sudah ditugaskan akan mengganti periode dan daftar izinnya. Histori perubahan tetap dicatat. Kosongkan tanggal akhir untuk penugasan tanpa batas tanggal.</p>
        <form method="POST" action="{{ route('admin.staff.assignments.store', $staff) }}" data-prevent-double-submit class="space-y-5">
            @csrf
            <x-form.select name="blood_center_id" label="UTD" :options="$centers" :required="true" />
            <div class="grid gap-5 sm:grid-cols-2">
                <x-form.input name="active_from" label="Tanggal mulai (WIB)" type="date" :value="now('Asia/Jakarta')->toDateString()" :required="true" />
                <x-form.input name="active_to" label="Tanggal akhir, termasuk hari ini (WIB)" type="date" />
            </div>
            <fieldset><legend class="mb-3 font-semibold">Izin sesuai kewenangan</legend><div class="grid gap-x-6 sm:grid-cols-2">
                @foreach (\App\Enums\StaffPermission::cases() as $permission)
                    <x-form.checkbox name="permissions[]" :id="'permission-'.$loop->index" :value="$permission->value" :label="$permission->label()" :checked="in_array($permission->value, (array)old('permissions', []), true)" />
                @endforeach
            </div></fieldset>
            <x-form.checkbox name="authority_confirmation" label="Saya telah memastikan kewenangan petugas untuk izin skrining, pemeriksaan, pelaksanaan donor, atau validasi stok siap pakai yang dipilih." />
            <x-form.textarea name="reason" id="assignment-reason" label="Alasan penugasan (administratif, tanpa data kesehatan)" :required="true" maxlength="500" />
            <x-button type="submit">Simpan penugasan & izin</x-button>
        </form>
    </x-card>
    <div>
        <h2 class="mb-4 text-xl font-bold">Penugasan tercatat</h2>
        <div class="grid gap-5">
            @forelse ($assignments as $assignment)
                <x-card>
                    <div class="flex flex-wrap items-start justify-between gap-3"><h3 class="text-lg font-bold">{{ $assignment->bloodCenter->name }}</h3><x-status-badge :tone="$assignment->is_active ? 'success' : 'neutral'">{{ $assignment->is_active ? 'Diaktifkan' : 'Dicabut' }}</x-status-badge></div>
                    <p class="mt-2 text-sm text-slate-600">Periode: {{ $assignment->active_from->timezone('Asia/Jakarta')->format('d/m/Y') }} — {{ $assignment->active_to?->timezone('Asia/Jakarta')->format('d/m/Y') ?? 'Tanpa batas tanggal' }}. Akses juga bergantung pada status akun dan UTD.</p>
                    <ul class="mt-4 list-disc space-y-1 pl-5 text-sm">@foreach ($assignment->permissions as $permission)<li>{{ $permission->permission->label() }}</li>@endforeach</ul>
                    @if ($assignment->is_active)
                        <form method="POST" action="{{ route('admin.staff.assignments.revoke', [$staff, $assignment]) }}" data-prevent-double-submit class="mt-5 space-y-3 border-t border-slate-200 pt-5">
                            @csrf @method('PATCH')
                            <x-form.input name="reason" :id="'revoke-reason-'.$assignment->id" label="Alasan pencabutan" :required="true" maxlength="500" />
                            <x-form.checkbox name="confirmation" :id="'revoke-confirm-'.$assignment->id" label="Saya memahami akses UTD ini akan dicabut." :required="true" />
                            <x-button type="submit" variant="secondary">Cabut penugasan</x-button>
                        </form>
                    @endif
                </x-card>
            @empty
                <x-feedback.empty-state title="Belum ada penugasan" description="Pilih UTD dan izin pada formulir di atas." />
            @endforelse
        </div>
    </div>
    <x-card>
        <h2 class="mb-4 text-xl font-bold">Riwayat perubahan penugasan</h2>
        @forelse ($assignmentHistories as $history)
            <div class="border-t border-slate-200 py-4 text-sm leading-6">
                <p class="font-semibold">Penugasan #{{ $history->staff_assignment_id }} · {{ $history->action === 'revoked' ? 'Dicabut' : 'Disimpan' }}</p>
                <p>{{ $history->reason }}</p><p class="text-slate-600">{{ $history->actor->name }} · {{ $history->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</p>
            </div>
        @empty <p class="text-slate-600">Belum ada perubahan.</p> @endforelse
        <div class="mt-4">{{ $assignmentHistories->links() }}</div>
    </x-card>
</div>
@endsection
