<?php

use App\Models\BloodRequest;
use App\Models\DashboardMedia;
use App\Models\StaffAssignment;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Storage;

// Read-only diagnostics: IDs/status/file availability only, no document contents.
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
foreach (DashboardMedia::all() as $media) {
    echo json_encode(['media' => $media->id, 'image' => (bool) $media->image_path, 'exists' => $media->image_path ? Storage::disk('local')->exists($media->image_path) : null]).PHP_EOL;
}
foreach (BloodRequest::with('documents')->get() as $ticket) {
    echo json_encode(['ticket' => $ticket->id, 'utd' => $ticket->blood_center_id, 'status' => $ticket->status, 'submitted' => $ticket->events()->where('status', 'pending_verification')->exists(), 'documents' => $ticket->documents->map(fn ($doc) => ['id' => $doc->id, 'status' => $doc->verification_status, 'exists' => Storage::disk('local')->exists($doc->private_path)])->all()]).PHP_EOL;
}
foreach (StaffAssignment::with('permissions')->get() as $assignment) {
    echo json_encode(['staff' => $assignment->user_id, 'utd' => $assignment->blood_center_id, 'active' => StaffAssignment::active()->whereKey($assignment->id)->exists(), 'permissions' => $assignment->permissions->pluck('permission')->all()]).PHP_EOL;
}
