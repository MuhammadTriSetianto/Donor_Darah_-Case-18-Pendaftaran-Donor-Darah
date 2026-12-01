<?php

namespace App\Http\Controllers;

use App\Models\BloodCenter;
use App\Models\BloodComponent;
use App\Models\BloodRequest;
use App\Models\BloodRequestDocument;
use App\Models\BloodStock;
use App\Models\Hospital;
use App\Services\AuditService;
use App\Services\BloodRequestService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BloodRequestController extends Controller
{
    public function __construct(private BloodRequestService $service, private AuditService $audit) {}

    public function index(Request $request, ?BloodCenter $bloodCenter = null)
    {
        $tickets = BloodRequest::with('center', 'component');
        $reviewCenters = collect();
        $pendingByCenter = collect();
        if ($bloodCenter) {
            $reviewCenters = BloodCenter::active()->whereIn('id', $request->user()->staffAssignments()->active()
                ->whereHas('permissions', fn ($query) => $query->where('permission', 'requests.verify'))
                ->select('blood_center_id'))->orderBy('name')->get();
            $pendingByCenter = BloodRequest::whereIn('blood_center_id', $reviewCenters->pluck('id'))
                ->where('status', 'pending_verification')
                ->whereHas('events', fn ($query) => $query->where('status', 'pending_verification'))
                ->selectRaw('blood_center_id, COUNT(*) as total')->groupBy('blood_center_id')->pluck('total', 'blood_center_id');
            $tickets->where('blood_center_id', $bloodCenter->id)->whereHas('events', fn ($q) => $q->where('status', 'pending_verification'))
                ->orderByRaw("CASE WHEN verified_urgency = 'urgent' THEN 0 ELSE 1 END");
        } else {
            $tickets->where('requester_id', $request->user()->id);
        }

        return response()->view('requests.index', ['activeCenter' => $bloodCenter, 'reviewCenters' => $reviewCenters, 'pendingByCenter' => $pendingByCenter, 'tickets' => $tickets->latest('updated_at')->paginate(20)])->header('Cache-Control', 'private, no-store');
    }

    public function form(?BloodRequest $ticket = null)
    {
        if ($ticket) {
            Gate::authorize('own', $ticket);
            abort_unless($ticket->editable(), 409);
        }

        return response()->view('requests.form', ['ticket' => $ticket, 'centers' => BloodCenter::active()->orderBy('name')->get(),
            'hospitals' => Hospital::where('is_active', true)->with('region')->orderBy('name')->get(), 'components' => BloodComponent::where('is_active', true)->orderBy('name')->get()])->header('Cache-Control', 'private, no-store');
    }

    public function save(Request $request, ?BloodRequest $ticket = null)
    {
        if ($ticket) {
            Gate::authorize('own', $ticket);
        }
        $rules = ['hospital_id' => ['required', 'integer', Rule::exists('hospitals', 'id')->where('is_active', true)],
            'blood_component_id' => ['required', 'integer', Rule::exists('blood_components', 'id')->where('is_active', true)],
            'blood_group' => ['required', Rule::in(array_keys(BloodStock::GROUPS))], 'rhesus' => ['required', Rule::in(array_keys(BloodStock::RHESUS))],
            'requested_urgency' => ['required', Rule::in(array_keys(BloodRequest::URGENCY))], 'requester_relation' => ['required', Rule::in(array_keys(BloodRequest::RELATIONS))],
            'quantity' => 'required|integer|between:1,2147483647', 'notes' => 'nullable|string|max:1000', 'document' => 'nullable|file|mimetypes:application/pdf|extensions:pdf|max:5120'];
        if (! $ticket) {
            $rules += ['blood_center_id' => ['required', 'integer', Rule::exists('blood_centers', 'id')->where('is_active', true)], 'request_number' => 'required|uuid'];
        } else {
            $rules['revision'] = 'required|integer|min:1';
        }
        $data = $request->validate($rules);
        unset($data['document'],$data['revision']);
        $ticket = $this->service->save($request->user(), $data, $ticket, $request->file('document'), $request->integer('revision'));

        return redirect()->route('user.requests.show', $ticket)->with('success', 'Data tiket tersimpan.');
    }

    public function show(Request $request, BloodRequest $ticket)
    {
        $center = $this->authorizeTicket($request, $ticket);
        $this->audit->record($request->user(), 'request.view', $ticket, [], $ticket->blood_center_id);

        return response()->view('requests.show', compact('ticket') + ['activeCenter' => $center])->header('Cache-Control', 'private, no-store');
    }

    public function change(Request $request, BloodRequest $ticket)
    {
        $center = $this->authorizeTicket($request, $ticket);
        $rules = ['status' => ['required', Rule::in(array_keys(BloodRequest::STATUSES))], 'revision' => 'required|integer|min:1'];
        if ($center) {
            $rules['reason'] = 'required|string|max:500';
            if ($request->input('status') === 'verified') {
                $rules['verified_urgency'] = ['required', Rule::in(array_keys(BloodRequest::URGENCY))];
                $rules['document_checked'] = 'required|accepted';
            }
        } elseif ($request->input('status') === 'pending_verification') {
            $rules['authorized'] = 'required|accepted';
        }
        $this->service->transition($request->user(), $ticket, $request->validate($rules), $center !== null);

        return ($center ? redirect()->route('staff.requests.show', [$center, $ticket]) : redirect()->route('user.requests.show', $ticket))
            ->with('success', 'Status tiket diperbarui.');
    }

    public function download(Request $request, BloodRequest $ticket, BloodRequestDocument $document)
    {
        $center = $this->authorizeTicket($request, $ticket);
        abort_unless($document->blood_request_id === $ticket->id, 404);
        abort_if($center && $document->verification_status === 'draft', 404);
        abort_unless(Storage::disk('local')->exists($document->private_path), 404);
        $preview = $request->boolean('preview');
        $this->audit->record($request->user(), $preview ? 'request.document.view' : 'request.document.download', $document, [], $ticket->blood_center_id);
        if ($preview) {
            return response()->file(Storage::disk('local')->path($document->private_path), [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="dokumen-'.$document->id.'.pdf"',
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        }

        return Storage::disk('local')->download($document->private_path, 'dokumen-'.$document->id.'.pdf', ['Content-Type' => 'application/pdf', 'Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff']);
    }

    private function authorizeTicket(Request $request, BloodRequest $ticket): ?BloodCenter
    {
        $center = $request->route('bloodCenter');
        if ($center) {
            abort_unless($ticket->blood_center_id === $center->id, 404);
        }
        Gate::authorize($center ? 'review' : 'own', $ticket);

        return $center;
    }

    public function staffShow(Request $request, BloodCenter $bloodCenter, BloodRequest $ticket)
    {
        return $this->show($request, $ticket);
    }

    public function staffChange(Request $request, BloodCenter $bloodCenter, BloodRequest $ticket)
    {
        return $this->change($request, $ticket);
    }

    public function staffDownload(Request $request, BloodCenter $bloodCenter, BloodRequest $ticket, BloodRequestDocument $document)
    {
        return $this->download($request, $ticket, $document);
    }
}
