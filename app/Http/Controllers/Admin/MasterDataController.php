<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MasterResource;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MasterDataRequest;
use App\Models\Region;
use App\Services\MasterDataService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class MasterDataController extends Controller
{
    public function index(Request $request, string $resource)
    {
        Gate::authorize('manage-master');
        $input = $request->validate(['q' => ['nullable', 'string', 'max:100'], 'status' => ['nullable', Rule::in(['active', 'archived'])]]);
        $kind = MasterResource::from($resource);
        $query = $kind->model()::query();
        if ($kind->isFacility()) {
            $query->with('region');
        } elseif ($kind === MasterResource::Regions) {
            $query->with('parent');
        }
        $query->when($input['q'] ?? null, fn ($q, $term) => $q->where(fn ($q) => $q->where('name', 'like', '%'.$term.'%')->orWhere('code', 'like', '%'.$term.'%')));
        $query->when($input['status'] ?? null, fn ($q, $status) => $q->where('is_active', $status === 'active'));

        return view('admin.master.index', ['kind' => $kind, 'records' => $query->orderBy('name')->paginate(10)->withQueryString()]);
    }

    public function create(string $resource)
    {
        Gate::authorize('manage-master');
        $kind = MasterResource::from($resource);

        return $this->form($kind, new ($kind->model()));
    }

    public function edit(string $resource, int $record)
    {
        Gate::authorize('manage-master');
        $kind = MasterResource::from($resource);

        return $this->form($kind, $kind->model()::findOrFail($record));
    }

    private function form(MasterResource $kind, $record)
    {
        return view($kind === MasterResource::Regions ? 'admin.regions.form' : 'admin.master.form', [
            'kind' => $kind, 'record' => $record,
            'regions' => Region::active()->where('id', '!=', $kind === MasterResource::Regions ? ($record->id ?? 0) : 0)->orderBy('name')->pluck('name', 'id'),
        ]);
    }

    public function store(MasterDataRequest $request, string $resource, MasterDataService $service)
    {
        $service->save($request->user(), MasterResource::from($resource), null, $request->validated());

        return redirect()->route('admin.master.index', $resource)->with('success', 'Data berhasil ditambahkan.');
    }

    public function update(MasterDataRequest $request, string $resource, int $record, MasterDataService $service)
    {
        $service->save($request->user(), MasterResource::from($resource), $record, $request->validated());

        return redirect()->route('admin.master.index', $resource)->with('success', 'Perubahan berhasil disimpan.');
    }

    public function archive(Request $request, string $resource, int $record, MasterDataService $service)
    {
        $request->validate(['confirmation' => ['accepted']]);
        $service->archive($request->user(), MasterResource::from($resource), $record);

        return back()->with('success', 'Data diarsipkan. Riwayat dan relasi tetap dipertahankan.');
    }
}
