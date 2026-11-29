<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\BloodCenter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CenterController extends Controller
{
    public function index(Request $request)
    {
        $assignments = $request->user()->staffAssignments()->active()->with(['bloodCenter', 'permissions'])->get();
        $selected = $assignments->firstWhere('blood_center_id', $request->session()->get('active_center_id')) ?? $assignments->first();
        $request->session()->put('active_center_id', $selected?->blood_center_id);

        return view('staff.dashboard', ['assignments' => $assignments, 'selected' => $selected, 'activeCenter' => $selected?->bloodCenter]);
    }

    public function select(Request $request)
    {
        $data = $request->validate(['blood_center_id' => ['required', 'integer']]);
        $center = BloodCenter::findOrFail($data['blood_center_id']);
        Gate::authorize('view', $center);
        $request->session()->put('active_center_id', $center->id);

        return redirect()->route('staff.dashboard')->with('success', 'UTD aktif diperbarui.');
    }

    public function show(Request $request, BloodCenter $bloodCenter)
    {
        Gate::authorize('view', $bloodCenter);
        $assignment = $request->user()->staffAssignments()->active()->where('blood_center_id', $bloodCenter->id)->with('permissions')->firstOrFail();

        return view('staff.center', ['activeCenter' => $bloodCenter, 'assignment' => $assignment]);
    }
}
