<?php

namespace App\Http\Controllers;

use App\Enums\StaffPermission;
use App\Models\BloodCenter;
use App\Models\BloodDonation;
use App\Models\DonationRegistration;
use App\Models\HealthScreening;
use App\Models\InformedConsent;
use App\Models\MedicalExamination;
use App\Services\AuditService;
use App\Services\DonationWorkflowService;
use App\Services\DonorBloodGroupFilter;
use App\Services\ScreeningService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DonationController extends Controller
{
    public function __construct(private DonationWorkflowService $workflow, private ScreeningService $screening, private AuditService $audit) {}

    public function history(Request $request)
    {
        $records = BloodDonation::where('status', 'completed')->whereNotNull('verified_by')->whereHas('booking', fn ($q) => $q->where('user_id', $request->user()->id))
            ->with('booking.schedule.center')->latest('ended_at')->paginate(20);
        $this->audit->record($request->user(), 'donation.history.view', $request->user());

        return response()->view('donation.history', compact('records'))->header('Cache-Control', 'private, no-store');
    }

    public function index(Request $request, BloodCenter $bloodCenter, DonorBloodGroupFilter $filter)
    {
        $this->authorizeStaff($request, $bloodCenter);
        $bookings = DonationRegistration::whereHas('schedule', fn ($q) => $q->where('blood_center_id', $bloodCenter->id))
            ->where('status', 'approved');
        $filter->apply($bookings, $request);
        $bookings = $bookings->with(['schedule', 'user', 'donation', 'user.donorProfile:id,user_id,blood_group,verified_blood_group'])
            ->latest('verified_at')->orderByDesc('id')->paginate(20)->withQueryString();

        return response()->view('donation.queue', ['activeCenter' => $bloodCenter, 'bookings' => $bookings])->header('Cache-Control', 'private, no-store');
    }

    public function show(Request $request, BloodCenter $bloodCenter, DonationRegistration $booking)
    {
        $this->authorizeStaff($request, $bloodCenter);
        abort_unless($booking->schedule->blood_center_id === $bloodCenter->id, 404);

        return $this->detail($request, $booking, $bloodCenter);
    }

    private function authorizeStaff(Request $request, BloodCenter $center): void
    {
        abort_unless($request->user()->hasCenterPermission($center->id, StaffPermission::PerformExaminations)
            || $request->user()->hasCenterPermission($center->id, StaffPermission::RecordDonations), 403);
    }

    private function detail(Request $request, DonationRegistration $booking, ?BloodCenter $center = null)
    {
        $approval = $this->screening->approval($booking);
        $exams = MedicalExamination::where('booking_event_id', $approval)->latest('id')->get();
        $reviewed = HealthScreening::where('booking_event_id', $approval)->latest('revision')->value('status') === 'reviewed';
        $confirmed = InformedConsent::where('booking_event_id', $approval)->latest('revision')->value('status') === 'confirmed';
        $this->audit->record($request->user(), 'donation.view', $booking, [], $booking->schedule->blood_center_id);

        return response()->view('donation.detail', compact('booking', 'approval', 'exams', 'reviewed', 'confirmed') + ['activeCenter' => $center])->header('Cache-Control', 'private, no-store');
    }

    public function examine(Request $request, BloodCenter $bloodCenter, DonationRegistration $booking)
    {
        abort_unless($booking->schedule->blood_center_id === $bloodCenter->id, 404);
        $rules = [
            'blood_group' => ['required', Rule::in(['A', 'B', 'AB', 'O'])],
            'rhesus' => ['required', Rule::in(['positive', 'negative'])],
            'blood_type_confirmed' => ['required', 'accepted'],
            'approval' => 'required|integer|min:1', 'exam_id' => 'required|integer|min:0',
            'measurements' => 'required|array:'.implode(',', array_keys(MedicalExamination::MEASURES)),
            'decision' => ['required', Rule::in(array_keys(MedicalExamination::DECISIONS))],
            'reason' => 'required|string|max:1000', 'notes' => 'nullable|string|max:1000',
        ];
        foreach (array_keys(MedicalExamination::MEASURES) as $key) {
            $rules['measurements.'.$key] = ['required', in_array($key, ['systolic_mmhg', 'diastolic_mmhg', 'pulse_bpm']) ? 'integer' : 'decimal:0,2', 'gt:0'];
        }
        $rules['measurements.systolic_mmhg'][] = 'gt:measurements.diastolic_mmhg';
        $this->workflow->record($request->user(), $booking, 'examine', $request->validate($rules));

        return redirect()->route('staff.donation', [$bloodCenter, $booking])->with('success', 'Pemeriksaan tersimpan.');
    }

    public function procedure(Request $request, BloodCenter $bloodCenter, DonationRegistration $booking)
    {
        abort_unless($booking->schedule->blood_center_id === $bloodCenter->id, 404);
        $rules = ['approval' => 'required|integer|min:1', 'action' => 'required|in:start,completed,stopped'];
        if ($request->input('action') === 'start') {
            $rules += ['exam_id' => 'required|integer|min:1', 'valid_now' => 'required|accepted'];
        } else {
            $rules += ['volume_ml' => ['required', 'integer', 'max:4294967295', $request->input('action') === 'completed' ? 'min:1' : 'min:0'],
                'symptoms' => 'nullable|string|max:1000', 'actions' => 'required|string|max:1000'];
        }
        $data = $request->validate($rules);
        $this->workflow->record($request->user(), $booking, $data['action'], $data);

        return redirect()->route('staff.donation', [$bloodCenter, $booking])->with('success', 'Pelaksanaan donor diperbarui.');
    }
}
