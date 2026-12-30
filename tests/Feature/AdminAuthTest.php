<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_renders_username_and_password_fields_only(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Masuk Panel Admin')
            ->assertSee('name="username"', false)
            ->assertSee('name="password"', false)
            ->assertDontSee('name="email"', false);
    }

    public function test_guest_is_redirected_to_login_from_admin_pages(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/produks')->assertRedirect('/admin/login');
        $this->get('/admin/invoices')->assertRedirect('/admin/login');
    }

    public function test_guest_receives_unauthorized_response_from_admin_api(): void
    {
        $this->getJson('/api/admin/dashboard')->assertUnauthorized();
        $this->postJson('/api/admin/customers', ['nama' => 'Budi'])->assertUnauthorized();
    }

    public function test_admin_can_login_with_username_and_password(): void
    {
        $user = User::factory()->create([
            'username' => 'aldi',
            'password' => 'secret123',
        ]);

        $this->post('/admin/login', [
            'username' => 'aldi',
            'password' => 'secret123',
        ])->assertRedirect('/admin');

        $this->assertAuthenticatedAs($user);
        $this->get('/admin')->assertOk();
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        User::factory()->create([
            'username' => 'aldi',
            'password' => 'secret123',
        ]);

        $this->from('/admin/login')
            ->post('/admin/login', [
                'username' => 'aldi',
                'password' => 'password-salah',
            ])
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_login_requires_username_and_password(): void
    {
        $this->from('/admin/login')
            ->post('/admin/login', [])
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors(['username', 'password']);

        $this->assertGuest();
    }

    public function test_authenticated_admin_visiting_login_page_is_redirected_to_admin(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/admin/login')
            ->assertRedirect('/admin');
    }

    public function test_admin_can_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/admin/logout')
            ->assertRedirect('/admin/login');

        $this->assertGuest();
    }
}
