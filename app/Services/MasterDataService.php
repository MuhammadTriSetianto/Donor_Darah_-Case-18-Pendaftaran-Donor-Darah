<?php

namespace App\Services;

use App\Enums\MasterResource;
use App\Models\Region;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class MasterDataService
{
    public function __construct(private AuditService $audit) {}

    public function save(User $actor, MasterResource $resource, ?int $id, array $data): Model
    {
        Gate::forUser($actor)->authorize('manage-master');

        return DB::transaction(function () use ($actor, $resource, $id, $data) {
            // Consistent locking prevents concurrent edits from creating a hierarchy cycle.
            $regions = Region::orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $class = $resource->model();
            $record = $id ? $class::whereKey($id)->lockForUpdate()->firstOrFail() : new $class;
            $parentId = $resource === MasterResource::Regions ? ($data['parent_id'] ?? null) : ($data['region_id'] ?? null);
            if ($parentId && ! ($regions->get($parentId)?->is_active)) {
                throw ValidationException::withMessages(['region_id' => 'Wilayah harus aktif.', 'parent_id' => 'Wilayah induk harus aktif.']);
            }
            if ($resource === MasterResource::Regions) {
                $visited = [];
                for ($cursor = $parentId; $cursor; $cursor = $regions->get($cursor)?->parent_id) {
                    if ((int) $cursor === $id || isset($visited[$cursor])) {
                        throw ValidationException::withMessages(['parent_id' => 'Wilayah induk tidak boleh membentuk siklus atau merujuk dirinya sendiri.']);
                    }
                    $visited[$cursor] = true;
                }
                if ($id && ! $data['is_active']) {
                    $this->ensureRegionCanBeArchived($record);
                }
            }
            $record->fill($data);
            $fields = array_keys($record->getDirty());
            $record->save();
            $this->audit->record($actor, $id ? 'master.updated' : 'master.created', $record, ['changed_fields' => $fields]);

            return $record;
        });
    }

    public function archive(User $actor, MasterResource $resource, int $id): void
    {
        Gate::forUser($actor)->authorize('manage-master');
        DB::transaction(function () use ($actor, $resource, $id) {
            Region::orderBy('id')->lockForUpdate()->get();
            $class = $resource->model();
            $record = $class::whereKey($id)->lockForUpdate()->firstOrFail();
            if ($resource === MasterResource::Regions) {
                $this->ensureRegionCanBeArchived($record);
            }
            if ($record->is_active) {
                $record->update(['is_active' => false]);
                $this->audit->record($actor, 'master.archived', $record);
            }
        });
    }

    private function ensureRegionCanBeArchived(Region $region): void
    {
        if ($region->children()->active()->exists() || $region->bloodCenters()->active()->exists() || $region->hospitals()->active()->exists()) {
            throw ValidationException::withMessages(['is_active' => 'Arsipkan atau pindahkan wilayah anak dan fasilitas aktif terlebih dahulu.']);
        }
    }
}
