<?php

namespace App\Http\Controllers;

use App\Models\BloodCenter;
use App\Models\DonationRegistration;
use App\Models\HealthScreening;
use App\Models\InformedConsent;
use App\Services\AuditService;
use App\Services\ScreeningService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ScreeningController extends Controller
{
    public function __construct(private ScreeningService $service, private AuditService $audit) {}

    public function index(BloodCenter $bloodCenter)
    {
        $bookings = DonationRegistration::whereHas('schedule', fn ($query) => $query->where('blood_center_id', $bloodCenter->id))
            ->where('status', 'approved')->with(['schedule', 'user'])->latest('verified_at')->paginate(20);

        return response()->view('staff.screenings', ['activeCenter' => $bloodCenter, 'bookings' => $bookings])->header('Cache-Control', 'private, no-store');
    }

    public function donor(Request $request, DonationRegistration $booking)
    {
        abort_unless($request->user()->id === $booking->user_id, 403);

        return $this->detail($request, $booking);
    }

    public function staff(Request $request, BloodCenter $bloodCenter, DonationRegistration $booking)
    {
        abort_unless($booking->schedule->blood_center_id === $bloodCenter->id, 404);

        return $this->detail($request, $booking, $bloodCenter);
    }

    private function detail(Request $request, DonationRegistration $booking, ?BloodCenter $center = null)
    {
        $approval = $this->service->approval($booking);
        $clinical = $center !== null;
        if ($request->isMethod('post')) {
            $statuses = $clinical ? ['revision', 'reviewed', 'confirmed'] : ['draft', 'submitted', 'agreed', 'declined', 'withdrawn'];
            $rules = ['status' => ['required', Rule::in($statuses)], 'approval' => 'required|integer|min:1', 'revision' => 'required|integer|min:0'];
            if (! $clinical && in_array($request->input('status'), ['draft', 'submitted'], true)) {
                $rules['answers'] = ['required', 'array:'.implode(',', array_keys(HealthScreening::QUESTIONS))];
                foreach (array_keys(HealthScreening::QUESTIONS) as $key) {
                    $rules['answers.'.$key] = [$request->input('status') === 'submitted' ? 'required' : 'nullable', 'string', 'max:1000'];
                }
            }
            if ($clinical && $request->input('status') === 'revision') {
                $rules['review_note'] = 'required|string|max:1000';
            }
            if ($request->input('status') === 'agreed') {
                $rules['document_version'] = ['required', Rule::in([InformedConsent::VERSION])];
            }
            $this->service->save($booking, $request->user()->id, $request->validate($rules));

            return redirect()->to($request->url())->with('success', 'Perubahan tersimpan.');
        }

        $screenings = HealthScreening::where('booking_event_id', $approval)
            ->when($clinical, fn ($query) => $query->where('status', '!=', 'draft'))->orderByDesc('revision')->get();
        $consents = InformedConsent::where('booking_event_id', $approval)->orderByDesc('revision')->get();
        $this->audit->record($request->user(), 'screening.view', $booking, [], $booking->schedule->blood_center_id);

        return response()->view('screening.detail', compact('approval', 'booking', 'screenings', 'consents', 'clinical') + ['activeCenter' => $center])
            ->header('Cache-Control', 'private, no-store');
    }
}
