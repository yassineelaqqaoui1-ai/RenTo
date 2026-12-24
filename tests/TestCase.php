<?php

namespace Tests;

use Illuminate\Contracts\Config\Repository;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Bootstrap\LoadConfiguration;
use Illuminate\Foundation\Bootstrap\LoadEnvironmentVariables;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    public function createApplication(): Application
    {
        $application = require dirname(__DIR__).'/bootstrap/app.php';

        $rejectCachedConfiguration = static function (Application $application): void {
            if (is_file($application->getCachedConfigPath())) {
                throw new RuntimeException('Tests require uncached configuration. Clear the configuration cache before running tests.');
            }
        };

        $application->beforeBootstrapping(LoadEnvironmentVariables::class, $rejectCachedConfiguration);
        $application->beforeBootstrapping(LoadConfiguration::class, $rejectCachedConfiguration);

        $application->afterBootstrapping(LoadConfiguration::class, static function (Application $application): void {
            $configuration = $application->make(Repository::class);
            $sqliteConnection = $configuration->get('database.connections.sqlite');

            if (! $application->environment('testing')
                || $configuration->get('database.default') !== 'sqlite'
                || ! is_array($sqliteConnection)
                || ($sqliteConnection['driver'] ?? null) !== 'sqlite'
                || ($sqliteConnection['database'] ?? null) !== ':memory:'
                || ! empty($sqliteConnection['url'])
                || isset($sqliteConnection['read'])
                || isset($sqliteConnection['write'])
                || $configuration->get('cache.default') !== 'array'
                || $configuration->get('session.driver') !== 'array'
                || $configuration->get('mail.default') !== 'array'
                || $configuration->get('queue.default') !== 'sync') {
                throw new RuntimeException('Tests require the testing environment, SQLite :memory:, and isolated cache, session, mail and queue drivers.');
            }

            $configuration->set('database.connections', ['sqlite' => $sqliteConnection]);
        });

        $application->make(Kernel::class)->bootstrap();

        return $application;
    }
}
