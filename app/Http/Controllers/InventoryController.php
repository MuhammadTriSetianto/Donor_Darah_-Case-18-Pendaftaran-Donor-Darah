<?php

namespace App\Http\Controllers;

use App\Models\BloodCenter;
use App\Models\BloodComponent;
use App\Models\BloodStock;
use App\Models\StockMovement;
use App\Services\AuditService;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    public function summary(Request $request)
    {
        $filter = $request->validate(['center' => 'nullable|integer|min:1', 'region' => 'nullable|integer|min:1', 'component' => 'nullable|integer|min:1', 'blood_group' => 'nullable|in:A,B,AB,O', 'rhesus' => 'nullable|in:positive,negative']);
        $query = BloodStock::where('is_published', true)->whereHas('center', fn ($q) => $q->active())->whereHas('component', fn ($q) => $q->where('is_active', true));
        $centers = BloodCenter::whereIn('id', (clone $query)->select('blood_center_id'))->with('region')->orderBy('name')->get();
        $stocks = $query->when($filter['center'] ?? null, fn ($q, $id) => $q->where('blood_center_id', $id))
            ->when($filter['component'] ?? null, fn ($q, $id) => $q->where('blood_component_id', $id))
            ->when($filter['blood_group'] ?? null, fn ($q, $group) => $q->where('blood_group', $group))
            ->when($filter['rhesus'] ?? null, fn ($q, $rh) => $q->where('rhesus', $rh))
            ->when($filter['region'] ?? null, fn ($q, $id) => $q->whereHas('center', fn ($center) => $center->where('region_id', $id)))
            ->with(['center.region', 'component'])->orderBy('blood_center_id')->orderBy('blood_component_id')->orderBy('blood_group')->orderBy('rhesus')->paginate(24)->withQueryString();

        return view('inventory.summary', compact('stocks', 'centers', 'filter') + ['components' => BloodComponent::where('is_active', true)->orderBy('code')->pluck('code', 'id')]);
    }

    public function index(BloodCenter $bloodCenter)
    {
        $balances = BloodStock::where('blood_center_id', $bloodCenter->id);
        $components = BloodComponent::where('is_active', true)->orWhereIn('id', (clone $balances)->select('blood_component_id'))->orderBy('name')->get();
        $movements = StockMovement::whereIn('blood_stock_id', (clone $balances)->select('id'))
            ->with(['stock.component', 'actor'])->latest('id')->paginate(15, ['*'], 'mutasi')->withQueryString();
        $stocks = $balances->with('component')->orderBy('blood_component_id')->orderBy('blood_group')->orderBy('rhesus')
            ->paginate(20, ['*'], 'saldo')->withQueryString();

        return response()->view('inventory.manage', compact('components', 'stocks', 'movements') + ['activeCenter' => $bloodCenter])->header('Cache-Control', 'private, no-store');
    }

    public function record(Request $request, BloodCenter $bloodCenter, StockService $service)
    {
        $service->record($request->user(), $bloodCenter, $request->all());

        return redirect()->route('staff.inventory', $bloodCenter)->with('success', 'Mutasi stok telah tercatat.');
    }

    public function publish(Request $request, BloodCenter $bloodCenter, BloodStock $stock, AuditService $audit)
    {
        abort_unless($stock->blood_center_id === $bloodCenter->id, 404);
        $data = $request->validate(['published' => 'required|boolean']);
        DB::transaction(function () use ($stock, $bloodCenter, $request, $data, $audit) {
            $stock = BloodStock::lockForUpdate()->findOrFail($stock->id);
            $stock->is_published = (bool) $data['published'];
            if ($stock->isDirty('is_published')) {
                $stock->save();
                $audit->record($request->user(), 'inventory.publication', $stock, ['published' => $stock->is_published], $bloodCenter->id);
            }
        });

        return redirect()->route('staff.inventory', $bloodCenter)->with('success', 'Pengaturan publikasi tersimpan.');
    }
}
