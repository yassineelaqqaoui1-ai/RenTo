<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use RuntimeException;

abstract class DemoSeeder extends Seeder
{
    final public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new RuntimeException('Demo seeders may only run in local or testing environments.');
        }

        $this->seed();
    }

    abstract protected function seed(): void;
}
