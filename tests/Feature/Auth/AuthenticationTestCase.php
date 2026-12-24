<?php

namespace Tests\Feature\Auth;

use Illuminate\Contracts\Config\Repository;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Bootstrap\LoadConfiguration;
use Illuminate\Foundation\Bootstrap\LoadEnvironmentVariables;
use PDO;
use RuntimeException;
use Tests\TestCase;

abstract class AuthenticationTestCase extends TestCase
{
    public function createApplication(): Application
    {
        foreach ([
            'APP_ENV' => 'testing',
            'APP_MAINTENANCE_DRIVER' => 'file',
            'BCRYPT_ROUNDS' => '4',
            'BROADCAST_CONNECTION' => 'null',
            'CACHE_STORE' => 'array',
            'DB_CONNECTION' => 'sqlite',
            'DB_DATABASE' => ':memory:',
            'DB_URL' => '',
            'MAIL_MAILER' => 'array',
            'QUEUE_CONNECTION' => 'sync',
            'SESSION_DRIVER' => 'array',
        ] as $name => $value) {
            putenv($name.'='.$value);
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }

        $application = require dirname(__DIR__, 3).'/bootstrap/app.php';

        $rejectCachedConfiguration = static function (Application $application): void {
            if (is_file($application->getCachedConfigPath())) {
                throw new RuntimeException('Authentication tests require uncached configuration.');
            }
        };

        $application->beforeBootstrapping(LoadEnvironmentVariables::class, $rejectCachedConfiguration);
        $application->beforeBootstrapping(LoadConfiguration::class, $rejectCachedConfiguration);
        $application->afterBootstrapping(LoadConfiguration::class, static function (Application $application): void {
            $configuration = $application->make(Repository::class);
            $sqlite = $configuration->get('database.connections.sqlite');

            if (! $application->environment('testing')
                || $configuration->get('database.default') !== 'sqlite'
                || ! is_array($sqlite)
                || ($sqlite['driver'] ?? null) !== 'sqlite'
                || ($sqlite['database'] ?? null) !== ':memory:'
                || ! empty($sqlite['url'])
                || isset($sqlite['read'])
                || isset($sqlite['write'])
                || $configuration->get('cache.default') !== 'array'
                || $configuration->get('session.driver') !== 'array'
                || $configuration->get('mail.default') !== 'array'
                || $configuration->get('queue.default') !== 'sync') {
                throw new RuntimeException('Authentication tests require SQLite :memory: and isolated application drivers.');
            }

            $configuration->set('database.connections', ['sqlite' => $sqlite]);
        });

        $application->make(Kernel::class)->bootstrap();

        $connection = $application->make('db')->connection()->getPdo();
        $databases = $connection->query('PRAGMA database_list')->fetchAll(PDO::FETCH_ASSOC);

        if ($connection->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'sqlite'
            || $databases !== [['seq' => 0, 'name' => 'main', 'file' => '']]) {
            throw new RuntimeException('Authentication tests must never use a persistent database.');
        }

        return $application;
    }

    protected function setUp(): void
    {
        parent::setUp();

        $exitCode = $this->app->make(Kernel::class)->call('migrate', [
            '--database' => 'sqlite',
            '--path' => ['database/migrations/2026_12_23_172509_create_users_table.php'],
            '--no-interaction' => true,
        ]);

        if ($exitCode !== 0) {
            throw new RuntimeException('The isolated authentication test schema could not be initialized.');
        }
    }
}
