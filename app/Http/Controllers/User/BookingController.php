<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\DonationRegistration;
use App\Models\DonationSchedule;
use App\Models\Region;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function schedules(Request $request)
    {
        $filters = $request->validate(['q' => 'nullable|string|max:100', 'type' => ['nullable', Rule::in(array_keys(DonationSchedule::TYPES))], 'region' => ['nullable', 'integer'], 'date' => ['nullable', 'date_format:Y-m-d']]);
        $query = DonationSchedule::with('center.region')->whereHas('center', fn ($q) => $q->active())->where('is_active', true)->where('start_at', '>', now())->withCount(['registrations as approved_count' => fn ($q) => $q->where('status', 'approved')]);
        $query->search($filters['q'] ?? null);
        if ($filters['type'] ?? null) {
            $query->where('event_type', $filters['type']);
        }
        if ($filters['region'] ?? null) {
            $query->whereHas('center', fn ($q) => $q->where('region_id', $filters['region']));
        }
        if ($filters['date'] ?? null) {
            $day = Carbon::parse($filters['date'], 'Asia/Jakarta');
            $query->whereBetween('start_at', [$day->copy()->startOfDay()->utc(), $day->endOfDay()->utc()]);
        }

        return view('user.schedules', ['schedules' => $query->orderBy('start_at')->paginate(15)->withQueryString(), 'regions' => Region::active()->orderBy('name')->pluck('name', 'id')]);
    }

    public function register(Request $request, DonationSchedule $schedule, BookingService $service)
    {
        $booking = $service->register($request->user(), $schedule);

        return redirect()->route('user.bookings.show', $booking)->with('success', 'Pendaftaran diterima untuk verifikasi petugas.');
    }

    public function index(Request $request)
    {
        $filters = $request->validate(['q' => 'nullable|string|max:100', 'status' => ['nullable', Rule::in(array_keys(DonationRegistration::STATUSES))]]);
        $bookings = DonationRegistration::with('schedule.center')->where('user_id', $request->user()->id)
            ->whereHas('schedule', fn ($q) => $q->search($filters['q'] ?? null))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->latest('updated_at')->paginate(15)->withQueryString();

        return view('user.bookings', compact('bookings'));
    }

    public function show(Request $request, DonationRegistration $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        return view('user.booking', ['booking' => $booking, 'events' => DB::table('booking_events')->where('donation_registration_id', $booking->id)->orderBy('id')->get()]);
    }

    public function cancel(Request $request, DonationRegistration $booking, BookingService $service)
    {
        $service->change($request->user(), $booking, 'cancelled');

        return back()->with('success', 'Pendaftaran dibatalkan.');
    }

    public function notifications(Request $request)
    {
        $unreadOnly = $request->query('tampil') === 'belum-dibaca';
        $query = $unreadOnly ? $request->user()->unreadNotifications() : $request->user()->notifications();

        return view('user.notifications', ['notifications' => $query->paginate(15)->withQueryString(), 'unreadOnly' => $unreadOnly]);
    }

    public function read(Request $request, string $id)
    {
        $notice = $request->user()->notifications()->findOrFail($id);
        $notice->markAsRead();
        if (isset($notice->data['request_id'])) {
            return redirect()->route('user.requests.show', $notice->data['request_id']);
        }

        return redirect()->route('user.bookings.show', $notice->data['booking_id']);
    }
}
