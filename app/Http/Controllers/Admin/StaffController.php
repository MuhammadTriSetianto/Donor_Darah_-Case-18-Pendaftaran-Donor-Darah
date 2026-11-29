<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AssignmentRequest;
use App\Http\Requests\Admin\StaffRequest;
use App\Models\BloodCenter;
use App\Models\StaffAssignment;
use App\Models\StaffAssignmentHistory;
use App\Models\User;
use App\Services\AuditService;
use App\Services\StaffService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('manage-staff');
        $data = $request->validate(['q' => ['nullable', 'string', 'max:100']]);
        $query = User::where('role', UserRole::MedicalStaff)->withCount('staffAssignments');
        $query->when($data['q'] ?? null, fn ($q, $term) => $q->where(fn ($q) => $q->where('name', 'like', '%'.$term.'%')->orWhere('email', 'like', '%'.$term.'%')));

        return view('admin.staff.index', ['staffMembers' => $query->orderBy('name')->paginate(15)->withQueryString()]);
    }

    public function create()
    {
        Gate::authorize('manage-staff');

        return view('admin.staff.create');
    }

    public function store(StaffRequest $request, StaffService $service)
    {
        $staff = $service->create($request->user(), $request->safe()->only(['name', 'email', 'phone', 'password']));

        return redirect()->route('admin.staff.show', $staff)->with('success', 'Akun petugas dibuat. Tambahkan penugasan dan izin UTD.');
    }

    public function show(User $staff)
    {
        Gate::authorize('manage', $staff);
        abort_unless($staff->role === UserRole::MedicalStaff, 404);

        return view('admin.staff.show', [
            'staff' => $staff,
            'assignments' => $staff->staffAssignments()->with(['bloodCenter', 'permissions'])->get(),
            'assignmentHistories' => StaffAssignmentHistory::whereIn('staff_assignment_id', $staff->staffAssignments()->select('id'))->with('actor')->latest('id')->paginate(10),
            'centers' => BloodCenter::active()->orderBy('name')->pluck('name', 'id'),
        ]);
    }

    public function update(Request $request, User $staff, AuditService $audit)
    {
        Gate::authorize('manage', $staff);
        abort_unless($staff->role === UserRole::MedicalStaff, 404);
        $data = $request->validate(['name' => ['required', 'string', 'max:150'], 'phone' => ['nullable', 'string', 'max:32', 'regex:/^[0-9+() .-]+$/']]);
        DB::transaction(function () use ($staff, $data, $request, $audit) {
            $staff->update($data);
            $audit->record($request->user(), 'staff.updated', $staff, ['changed_fields' => array_keys($data)]);
        });

        return back()->with('success', 'Data petugas disimpan.');
    }

    public function assign(AssignmentRequest $request, User $staff, StaffService $service)
    {
        $service->assign($request->user(), $staff, $request->validated());

        return back()->with('success', 'Penugasan dan izin UTD disimpan.');
    }

    public function revoke(Request $request, User $staff, StaffAssignment $assignment, StaffService $service)
    {
        $data = $request->validate(['reason' => ['required', 'string', 'min:3', 'max:500'], 'confirmation' => ['accepted']]);
        $service->revoke($request->user(), $staff, $assignment, $data['reason']);

        return back()->with('success', 'Penugasan dicabut. Histori tetap tersedia.');
    }
}
