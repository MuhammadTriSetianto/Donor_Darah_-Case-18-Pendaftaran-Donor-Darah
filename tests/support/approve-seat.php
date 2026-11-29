<?php

use App\Models\DonationRegistration;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Validation\ValidationException;

require dirname(__DIR__, 2).'/vendor/autoload.php';
$app = require dirname(__DIR__, 2).'/bootstrap/app.php';
$app->loadEnvironmentFrom('.env.testing');
$app->make(Kernel::class)->bootstrap();
if (config('database.connections.mysql.database') !== 'donor_app_test' || ! app()->environment('testing')) {
    exit(2);
}
try {
    echo "ready\n";
    flush();
    app(BookingService::class)->change(User::findOrFail($argv[1]), DonationRegistration::findOrFail($argv[2]), 'approved');
    echo 'approved';
} catch (ValidationException $e) {
    echo 'full';
}
