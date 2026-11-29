<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use LogicException;

abstract class TestCase extends BaseTestCase
{
    protected function signIn(User $user): static
    {
        $user->refresh();
        $this->actingAs($user);
        $this->withSession(['auth_version' => $user->session_version]);

        return $this;
    }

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
