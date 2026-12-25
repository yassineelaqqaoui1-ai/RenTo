<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;

class RegistrationTest extends AuthenticationTestCase
{
    public function test_guests_can_open_the_registration_form(): void
    {
        $response = $this->get(route('register'));

        $response->assertOk()
            ->assertSee('name="email"', false)
            ->assertSee('name="password_confirmation"', false)
            ->assertSee('name="_token"', false);
    }

    public function test_registration_creates_an_authenticated_client_with_a_hashed_password(): void
    {
        $payload = array_replace($this->registrationPayload(), [
            'name' => '  Camille Dupont  ',
            'email' => '  CAMILLE@EXAMPLE.TEST  ',
            'role' => 'admin',
            'id' => 9999,
            'email_verified_at' => '2020-01-01 00:00:00',
            'remember_token' => 'untrusted-token',
        ]);

        $response = $this->post(route('register.store'), $payload);

        $response->assertRedirectToRoute('client.dashboard')->assertSessionHasNoErrors();
        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseHas('users', [
            'name' => 'Camille Dupont',
            'email' => 'camille@example.test',
            'telephone' => '0612345678',
            'role' => 'client',
            'email_verified_at' => null,
            'remember_token' => null,
        ]);

        $user = User::query()->firstOrFail();

        $this->assertNotSame(9999, $user->getKey());
        $this->assertNotSame($payload['password'], $user->password);
        $this->assertTrue(Hash::check($payload['password'], $user->password));
        $this->assertAuthenticatedAs($user);
    }

    public function test_registration_accepts_an_omitted_optional_telephone(): void
    {
        $payload = $this->registrationPayload();
        unset($payload['telephone']);

        $response = $this->post(route('register.store'), $payload);

        $response->assertRedirectToRoute('client.dashboard')->assertSessionHasNoErrors();
        $this->assertDatabaseHas('users', [
            'email' => $payload['email'],
            'telephone' => null,
            'role' => 'client',
        ]);
    }

    public function test_registration_requires_name_email_and_password_in_french(): void
    {
        $response = $this->from(route('register'))->post(route('register.store'), []);

        $response->assertRedirectToRoute('register')->assertSessionHasErrors([
            'name' => 'Le nom est obligatoire.',
            'email' => 'L’adresse e-mail est obligatoire.',
            'password' => 'Le mot de passe est obligatoire.',
        ]);
        $this->assertDatabaseCount('users', 0);
        $this->assertGuest();
    }

    public function test_registration_rejects_an_existing_email_after_normalization(): void
    {
        User::factory()->create(['email' => 'camille@example.test']);
        $payload = array_replace($this->registrationPayload(), ['email' => '  CAMILLE@EXAMPLE.TEST  ']);

        $response = $this->from(route('register'))->post(route('register.store'), $payload);

        $response->assertRedirectToRoute('register')->assertSessionHasErrors([
            'email' => 'Cette adresse e-mail est déjà utilisée.',
        ]);
        $this->assertDatabaseCount('users', 1);
        $this->assertGuest();
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    #[DataProvider('invalidRegistrationInputs')]
    public function test_registration_rejects_invalid_values_without_creating_a_user(
        array $overrides,
        string $field,
        string $message,
    ): void {
        $payload = array_replace($this->registrationPayload(), $overrides);

        $response = $this->from(route('register'))->post(route('register.store'), $payload);

        $response->assertRedirectToRoute('register')->assertSessionHasErrors([$field => $message]);
        $this->assertDatabaseCount('users', 0);
        $this->assertGuest();
    }

    #[DataProvider('acceptedPasswords')]
    public function test_registration_accepts_password_length_boundaries(string $password): void
    {
        $payload = array_replace($this->registrationPayload(), [
            'password' => $password,
            'password_confirmation' => $password,
            'name' => str_repeat('N', 255),
            'telephone' => str_repeat('1', 20),
        ]);

        $response = $this->post(route('register.store'), $payload);

        $response->assertRedirectToRoute('client.dashboard')->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check($password, User::query()->firstOrFail()->password));
    }

    public function test_failed_registration_does_not_flash_passwords_into_the_session(): void
    {
        $payload = array_replace($this->registrationPayload(), ['email' => 'invalid-email']);

        $response = $this->from(route('register'))->post(route('register.store'), $payload);

        $response->assertSessionHasErrors('email')
            ->assertSessionMissing('_old_input.password')
            ->assertSessionMissing('_old_input.password_confirmation');
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Saisissez une adresse e-mail valide.')
            ->assertDontSee($payload['password']);
    }

    /**
     * @return array<string, array{array<string, mixed>, string, string}>
     */
    public static function invalidRegistrationInputs(): array
    {
        return [
            'name too long' => [
                ['name' => str_repeat('N', 256)],
                'name',
                'Le nom ne doit pas dépasser 255 caractères.',
            ],
            'email invalid' => [
                ['email' => 'invalid-email'],
                'email',
                'Saisissez une adresse e-mail valide.',
            ],
            'email too long' => [
                ['email' => str_repeat('a', 245).'@example.test'],
                'email',
                'Saisissez une adresse e-mail valide.',
            ],
            'telephone too long' => [
                ['telephone' => str_repeat('1', 21)],
                'telephone',
                'Le téléphone ne doit pas dépasser 20 caractères.',
            ],
            'password too short' => [
                ['password' => 'Abcdefghi12', 'password_confirmation' => 'Abcdefghi12'],
                'password',
                'Le mot de passe doit contenir au moins 12 caractères.',
            ],
            'password too long' => [
                ['password' => str_repeat('a', 72).'1', 'password_confirmation' => str_repeat('a', 72).'1'],
                'password',
                'Le mot de passe ne doit pas dépasser 72 caractères.',
            ],
            'password exceeds byte limit' => [
                ['password' => str_repeat('é', 36).'A1', 'password_confirmation' => str_repeat('é', 36).'A1'],
                'password',
                'Le mot de passe ne doit pas dépasser 72 octets.',
            ],
            'password without letters' => [
                ['password' => '123456789012', 'password_confirmation' => '123456789012'],
                'password',
                'Le mot de passe doit contenir au moins une lettre.',
            ],
            'password without numbers' => [
                ['password' => 'Abcdefghijkl', 'password_confirmation' => 'Abcdefghijkl'],
                'password',
                'Le mot de passe doit contenir au moins un chiffre.',
            ],
            'password confirmation differs' => [
                ['password_confirmation' => 'AnotherPassword123'],
                'password',
                'La confirmation du mot de passe ne correspond pas.',
            ],
            'password confirmation omitted' => [
                ['password_confirmation' => null],
                'password',
                'La confirmation du mot de passe ne correspond pas.',
            ],
        ];
    }

    /**
     * @return array<string, array{string}>
     */
    public static function acceptedPasswords(): array
    {
        return [
            'minimum length' => ['Abcdefghij12'],
            'maximum length' => ['A'.str_repeat('b', 70).'1'],
        ];
    }

    /**
     * @return array{name: string, email: string, telephone: string, password: string, password_confirmation: string}
     */
    private function registrationPayload(): array
    {
        return [
            'name' => 'Camille Dupont',
            'email' => 'camille@example.test',
            'telephone' => '0612345678',
            'password' => 'CorrectPassword123',
            'password_confirmation' => 'CorrectPassword123',
        ];
    }
}
