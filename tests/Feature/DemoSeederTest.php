<?php

namespace Tests\Feature;

use Database\Seeders\ArticleImageSeeder;
use Database\Seeders\ArticleSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoSeeder;
use Database\Seeders\LocationSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Database\ConnectionResolverInterface;
use Illuminate\Database\Eloquent\Model;
use Mockery;
use Mockery\MockInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class DemoSeederTest extends TestCase
{
    /**
     * @param  class-string<DemoSeeder>  $seederClass
     */
    #[DataProvider('disallowedSeederEnvironments')]
    public function test_demo_seeders_reject_disallowed_environments_before_accessing_the_database(
        string $seederClass,
        string $environment,
    ): void {
        $originalEnvironment = $this->app->environment();
        $originalResolver = Model::getConnectionResolver();
        /** @var ConnectionResolverInterface&MockInterface $connectionResolver */
        $connectionResolver = Mockery::mock(ConnectionResolverInterface::class);
        $connectionResolver->shouldNotReceive('connection');
        Model::setConnectionResolver($connectionResolver);
        $this->app->detectEnvironment(fn (): string => $environment);
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Demo seeders may only run in local or testing environments.');

        try {
            $this->app->make($seederClass)->run();
        } finally {
            Model::setConnectionResolver($originalResolver);
            $this->app->detectEnvironment(fn (): string => $originalEnvironment);
        }
    }

    #[DataProvider('allowedEnvironments')]
    public function test_demo_seeding_runs_in_allowed_environments(string $environment): void
    {
        $originalEnvironment = $this->app->environment();
        $this->app->detectEnvironment(fn (): string => $environment);
        $seeder = new class extends DemoSeeder
        {
            public bool $hasSeeded = false;

            protected function seed(): void
            {
                $this->hasSeeded = true;
            }
        };

        try {
            $seeder->run();

            $this->assertTrue($seeder->hasSeeded);
        } finally {
            $this->app->detectEnvironment(fn (): string => $originalEnvironment);
        }
    }

    /**
     * @return iterable<string, array{class-string<DemoSeeder>, string}>
     */
    public static function disallowedSeederEnvironments(): iterable
    {
        foreach ([
            DatabaseSeeder::class,
            UserSeeder::class,
            CategorySeeder::class,
            ArticleSeeder::class,
            ArticleImageSeeder::class,
            LocationSeeder::class,
        ] as $seederClass) {
            foreach (['production', 'staging'] as $environment) {
                yield $seederClass.' in '.$environment => [$seederClass, $environment];
            }
        }
    }

    /**
     * @return array<string, array{string}>
     */
    public static function allowedEnvironments(): array
    {
        return [
            'local' => ['local'],
            'testing' => ['testing'],
        ];
    }
}
