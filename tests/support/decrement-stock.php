<?php

use App\Models\BloodCenter;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Validation\ValidationException;

require dirname(__DIR__, 2).'/vendor/autoload.php';
$app = require dirname(__DIR__, 2).'/bootstrap/app.php';
$app->loadEnvironmentFrom('.env.testing');
$app->make(Kernel::class)->bootstrap();
if (! app()->environment('testing') || config('database.connections.mysql.database') !== 'donor_app_test') {
    exit(2);
}
$actor = User::findOrFail($argv[1]);
$center = BloodCenter::findOrFail($argv[2]);
echo "ready\n";
flush();
try {
    app(StockService::class)->record($actor, $center, [
        'blood_component_id' => $argv[3], 'movement_type' => 'decrease', 'blood_group' => 'O', 'rhesus' => 'positive',
        'quantity' => 1, 'reason' => 'Simulasi paralel', 'reference' => 'QA', 'idempotency_key' => $argv[4],
    ]);
    echo 'recorded';
} catch (ValidationException $exception) {
    if (! isset($exception->errors()['quantity'])) {
        throw $exception;
    }
    echo 'insufficient';
}
