<?php

use Dotenv\Dotenv;
use Symfony\Component\Console\Input\ArgvInput;

require __DIR__.'/../vendor/autoload.php';

$environmentPath = __DIR__.'/../.env';

if (! is_file($environmentPath)) {
    copy(__DIR__.'/../.env.example', $environmentPath);
}

$values = Dotenv::parse(file_get_contents($environmentPath));

if (! empty($values['APP_KEY'])) {
    echo "Environment ready; existing application key retained.\n";
    exit(0);
}

$app = require __DIR__.'/../bootstrap/app.php';
exit($app->handleCommand(new ArgvInput(['artisan', 'key:generate', '--ansi'])));
