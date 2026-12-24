<?php

namespace Tests\Feature\Models;

use App\Models\User;
use Tests\TestCase;

class UserTest extends TestCase
{
    public function test_serialization_exposes_profile_without_password_or_remember_token(): void
    {
        $user = User::factory()->unverified()->make([
            'name' => 'RenTo User',
            'email' => 'user@example.test',
            'telephone' => '0600000000',
        ]);

        $serializedUser = $user->toArray();

        $this->assertSame([
            'name' => 'RenTo User',
            'email' => 'user@example.test',
            'email_verified_at' => null,
            'telephone' => '0600000000',
        ], $serializedUser);
    }
}
