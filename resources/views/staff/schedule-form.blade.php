{{--
    File: resources/views/staff/schedule-form.blade.php
    View: staff.schedule-form
    Fungsi: Partial form tambah atau ubah jadwal, dipakai oleh staff.schedules dan staff.schedule.
--}}
<form method="POST" action="{{ isset($schedule) ? route('staff.schedules.update',[$center,$schedule]) : route('staff.schedules.store',$center) }}" class="grid gap-4 sm:grid-cols-2" data-prevent-double-submit>@csrf @isset($schedule) @method('PUT') @endisset
<p class="action-help sm:col-span-2">Jadwal aktif dapat dipilih pendonor selama masih mendatang. Arsipkan jadwal untuk menutup pendaftaran baru.</p>
<x-form.input name="title" label="Nama kegiatan" :value="$schedule->title ?? ''" :required="true"/>
<x-form.select name="event_type" label="Jenis kegiatan" :options="\App\Models\DonationSchedule::TYPES" :value="$schedule->event_type ?? 'regular'" :required="true"/>
<x-form.input name="location" label="Lokasi" :value="$schedule->location ?? ''" :required="true"/>
<x-form.input name="capacity" type="number" min="1" label="Kuota" :value="$schedule->capacity ?? null" :required="true"/>
@foreach(['start_at'=>'Mulai','end_at'=>'Selesai'] as $key=>$label)<x-form.input :name="$key" type="datetime-local" :label="$label.' (WIB)'" :value="isset($schedule) ? $schedule->$key->timezone('Asia/Jakarta')->format('Y-m-d\TH:i') : null" :required="true"/>@endforeach
<x-form.select name="is_active" label="Status jadwal" :options="[1=>'Aktif',0=>'Diarsipkan']" :value="isset($schedule) ? (int)$schedule->is_active : 1" :required="true"/>
<x-button type="submit">Simpan jadwal</x-button></form>
