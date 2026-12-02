<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\BloodCenter;
use App\Models\DonationRegistration;
use App\Models\DonationSchedule;
use App\Services\AuditService;
use App\Services\BookingService;
use App\Services\DonorBloodGroupFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ScheduleController extends Controller
{
    public function index(BloodCenter $bloodCenter)
    {
        return view('staff.schedules', ['center' => $bloodCenter, 'schedules' => DonationSchedule::whereBelongsTo($bloodCenter, 'center')->orderByDesc('start_at')->paginate(15)]);
    }

    private function scope(BloodCenter $center, DonationSchedule $schedule): void
    {
        abort_unless($schedule->blood_center_id === $center->id, 404);
    }

    public function edit(Request $request, BloodCenter $bloodCenter, DonationSchedule $schedule, DonorBloodGroupFilter $filter)
    {
        $this->scope($bloodCenter, $schedule);

        $bookings = $schedule->registrations();
        $filter->apply($bookings, $request);

        return response()->view('staff.schedule', ['center' => $bloodCenter, 'schedule' => $schedule,
            'bookings' => $bookings->with(['user', 'user.donorProfile:id,user_id,blood_group,verified_blood_group'])->orderByRaw('queue_number IS NULL')->orderBy('queue_number')->orderBy('id')->paginate(25)->withQueryString()])
            ->header('Cache-Control', 'private, no-store');
    }

    public function save(Request $request, BloodCenter $bloodCenter, AuditService $audit, ?DonationSchedule $schedule = null)
    {
        if ($schedule) {
            $this->scope($bloodCenter, $schedule);
        }
        $data = $request->validate(['title' => 'required|string|max:150', 'location' => 'required|string|max:255', 'event_type' => ['required', Rule::in(array_keys(DonationSchedule::TYPES))], 'start_at' => 'required|date_format:Y-m-d\TH:i', 'end_at' => 'required|date_format:Y-m-d\TH:i|after:start_at', 'capacity' => 'required|integer|min:1|max:10000', 'is_active' => 'required|boolean']);
        foreach (['start_at', 'end_at'] as $field) {
            $data[$field] = Carbon::parse($data[$field], 'Asia/Jakarta')->utc();
        }
        $saved = DB::transaction(function () use ($request, $bloodCenter, $schedule, $data, $audit) {
            $record = $schedule ? DonationSchedule::lockForUpdate()->findOrFail($schedule->id) : new DonationSchedule(['blood_center_id' => $bloodCenter->id, 'created_by' => $request->user()->id]);
            if ($data['start_at']->isPast()) {
                throw ValidationException::withMessages(['start_at' => 'Pilih jadwal mendatang.']);
            }
            if ($record->exists && $record->registrations()->whereIn('status', ['approved', 'pending'])->exists()) {
                if (! $data['is_active'] || ! $record->start_at->equalTo($data['start_at']) || ! $record->end_at->equalTo($data['end_at']) || $data['location'] !== $record->location) {
                    throw ValidationException::withMessages(['schedule' => 'Waktu, lokasi, dan penutupan terkunci selama ada pendaftaran aktif.']);
                }
                if ($data['capacity'] < $record->registrations()->where('status', 'approved')->count()) {
                    throw ValidationException::withMessages(['capacity' => 'Kuota lebih kecil dari jumlah disetujui.']);
                }
            }
            $record->fill($data)->save();
            $audit->record($request->user(), 'schedule.saved', $record, [], $bloodCenter->id);

            return $record;
        });

        return redirect()->route('staff.schedules.edit', [$bloodCenter, $saved])->with('success', 'Jadwal disimpan.');
    }

    public function review(Request $request, BloodCenter $bloodCenter, DonationSchedule $schedule, DonationRegistration $booking, BookingService $service)
    {
        $this->scope($bloodCenter, $schedule);
        abort_unless($booking->donation_schedule_id === $schedule->id, 404);
        $data = $request->validate(['status' => ['required', Rule::in(['approved', 'rejected'])], 'reason' => 'nullable|required_if:status,rejected|string|max:255']);
        $service->change($request->user(), $booking, $data['status'], $data['reason'] ?? null);

        return back()->with('success', 'Keputusan tersimpan dan pengguna mendapat notifikasi.');
    }
}
