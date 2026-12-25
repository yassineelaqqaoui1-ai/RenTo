<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use PHPUnit\Framework\Attributes\DataProvider;

class RoleAccessTest extends AuthenticationTestCase
{
    #[DataProvider('rolesAndDashboards')]
    public function test_guests_are_redirected_to_login(string $role, string $dashboard, string $otherDashboard): void
    {
        $response = $this->get(route($dashboard));

        $response->assertRedirectToRoute('login');
        $this->assertGuest();
    }

    #[DataProvider('rolesAndDashboards')]
    public function test_users_can_open_the_dashboard_for_their_role(string $role, string $dashboard, string $otherDashboard): void
    {
        $user = User::factory()->create(['role' => $role]);

        $response = $this->actingAs($user)->get(route($dashboard));

        $response->assertOk()
            ->assertSee($user->name)
            ->assertSee($user->email)
            ->assertSee('Espace temporaire')
            ->assertSee('name="_token"', false);
        $this->assertAuthenticatedAs($user);
    }

    #[DataProvider('rolesAndDashboards')]
    public function test_users_cannot_open_the_other_role_dashboard(string $role, string $dashboard, string $otherDashboard): void
    {
        $user = User::factory()->create(['role' => $role]);

        $response = $this->actingAs($user)->get(route($otherDashboard));

        $response->assertForbidden();
        $this->assertAuthenticatedAs($user);
    }

    #[DataProvider('rolesAndDashboards')]
    public function test_login_redirects_to_the_authenticated_users_dashboard(string $role, string $dashboard, string $otherDashboard): void
    {
        $user = User::factory()->create(['role' => $role]);
        $this->startSession();
        $previousSessionId = session()->getId();

        $response = $this->withSession(['url.intended' => 'https://example.invalid/redirect'])
            ->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'password',
                'role' => $role === 'admin' ? 'client' : 'admin',
            ]);

        $response->assertRedirectToRoute($dashboard)->assertSessionHasNoErrors();
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($previousSessionId, session()->getId());
    }

    #[DataProvider('rolesAndDashboards')]
    public function test_compatibility_pages_redirect_to_the_users_dashboard(string $role, string $dashboard, string $otherDashboard): void
    {
        $user = User::factory()->create(['role' => $role]);
        $this->actingAs($user);

        $this->get(route('dashboard'))->assertRedirectToRoute($dashboard);
        $this->get(route('auth.check'))->assertRedirectToRoute($dashboard);
    }

    #[DataProvider('rolesAndDashboards')]
    public function test_authenticated_users_are_redirected_away_from_authentication_forms(string $role, string $dashboard, string $otherDashboard): void
    {
        $user = User::factory()->create(['role' => $role]);
        $this->actingAs($user);

        $this->get(route('login'))->assertRedirectToRoute('dashboard');
        $this->get(route('register'))->assertRedirectToRoute('dashboard');
        $this->get(route('dashboard'))->assertRedirectToRoute($dashboard);
    }

    #[DataProvider('rolesAndDashboards')]
    public function test_role_parameters_and_headers_cannot_grant_access(string $role, string $dashboard, string $otherDashboard): void
    {
        $user = User::factory()->create(['role' => $role]);
        $forgedRole = $role === 'admin' ? 'client' : 'admin';

        $response = $this->actingAs($user)->get(route($otherDashboard, ['role' => $forgedRole]), [
            'X-Role' => $forgedRole,
        ]);

        $response->assertForbidden();
        $this->assertSame($role, $user->fresh()->getAttribute('role'));
    }

    #[DataProvider('rolesAndDashboards')]
    public function test_dashboard_escapes_the_users_name(string $role, string $dashboard, string $otherDashboard): void
    {
        $name = '<script>alert("xss")</script>';
        $user = User::factory()->create(['role' => $role, 'name' => $name]);

        $response = $this->actingAs($user)->get(route($dashboard));

        $response->assertOk()->assertSee($name)->assertDontSee($name, false);
    }

    #[DataProvider('rolesAndDashboards')]
    public function test_logout_removes_access_to_the_dashboard(string $role, string $dashboard, string $otherDashboard): void
    {
        $user = User::factory()->create(['role' => $role]);
        $this->actingAs($user)->withSession(['private_value' => 'must be cleared']);

        $response = $this->post(route('logout'));

        $response->assertRedirectToRoute('login')->assertSessionMissing('private_value');
        $this->assertGuest();
        $this->get(route($dashboard))->assertRedirectToRoute('login');
    }

    public function test_unknown_roles_are_refused_instead_of_becoming_clients(): void
    {
        $user = User::factory()->make();
        $user->setAttribute('role', 'unknown');
        $this->actingAs($user);

        $this->get(route('dashboard'))->assertForbidden();
        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('client.dashboard'))->assertForbidden();
    }

    /**
     * @return array<string, array{string, string, string}>
     */
    public static function rolesAndDashboards(): array
    {
        return [
            'administrator' => ['admin', 'admin.dashboard', 'client.dashboard'],
            'client' => ['client', 'client.dashboard', 'admin.dashboard'],
        ];
    }
}
