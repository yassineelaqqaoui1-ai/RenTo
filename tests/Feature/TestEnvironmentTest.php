<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use PDO;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Process\Process;
use Tests\TestCase;

class TestEnvironmentTest extends TestCase
{
    public function test_database_uses_sqlite_without_a_persistent_file(): void
    {
        $connection = DB::connection()->getPdo();

        $databases = $connection->query('PRAGMA database_list')->fetchAll(PDO::FETCH_ASSOC);

        $this->assertSame('sqlite', $connection->getAttribute(PDO::ATTR_DRIVER_NAME));
        $this->assertSame([['seq' => 0, 'name' => 'main', 'file' => '']], $databases);
    }

    #[DataProvider('externalConnections')]
    public function test_external_database_connections_are_unavailable(string $connection): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Database connection [{$connection}] not configured.");

        DB::connection($connection);
    }

    public function test_inherited_environment_cannot_redirect_tests_to_an_external_database(): void
    {
        $process = $this->databaseIsolationProcess([
            'APP_ENV' => 'production',
            'DB_CONNECTION' => 'mariadb',
            'DB_DATABASE' => 'must_not_be_used',
            'DB_URL' => 'mysql://unused:unused@192.0.2.1/must_not_be_used',
            'CACHE_STORE' => 'database',
            'SESSION_DRIVER' => 'database',
            'MAIL_MAILER' => 'smtp',
            'QUEUE_CONNECTION' => 'database',
        ]);

        $exitCode = $process->run();

        $this->assertSame(0, $exitCode, $process->getOutput().$process->getErrorOutput());
    }

    public function test_cached_configuration_is_rejected_before_database_access(): void
    {
        $process = $this->databaseIsolationProcess([
            'APP_CONFIG_CACHE' => 'tests/Feature/TestEnvironmentTest.php',
        ]);

        $process->run();

        $this->assertFalse($process->isSuccessful());
        $this->assertStringContainsString('Tests require uncached configuration.', $process->getOutput());
    }

    /**
     * @return array<string, array{string}>
     */
    public static function externalConnections(): array
    {
        return [
            'mysql' => ['mysql'],
            'mariadb' => ['mariadb'],
            'pgsql' => ['pgsql'],
            'sqlsrv' => ['sqlsrv'],
        ];
    }

    /**
     * @param  array<string, string>  $environment
     */
    private function databaseIsolationProcess(array $environment): Process
    {
        return new Process([
            PHP_BINARY,
            base_path('vendor/bin/phpunit'),
            '--configuration',
            base_path('phpunit.xml'),
            '--do-not-cache-result',
            '--colors=never',
            '--filter=test_database_uses_sqlite_without_a_persistent_file',
        ], base_path(), $environment);
    }
}
