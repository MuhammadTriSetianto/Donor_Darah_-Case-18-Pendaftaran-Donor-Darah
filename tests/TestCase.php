<?php

namespace Tests;

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use LogicException;

abstract class TestCase extends BaseTestCase
{
    public function createApplication(): Application
    {
        $app = parent::createApplication();

        // Fail before test traits open transactions or touch a database.
        if (! $app->environment('testing')
            || config('database.default') !== 'mysql'
            || config('database.connections.mysql.database') !== 'donor_app_test') {
            throw new LogicException('Tests require the separate MySQL donor_app_test database. Check .env.testing and clear cached configuration.');
        }

        return $app;
    }
}
