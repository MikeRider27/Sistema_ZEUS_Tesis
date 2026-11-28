<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Smoke tests for the authentication boundary. They don't touch the
 * PostgreSQL schema, so they run on the in-memory test database.
 */
class AuthenticationTest extends TestCase
{
    public function test_root_redirects_to_dashboard(): void
    {
        $this->get('/')->assertRedirect(route('dashboard'));
    }

    public function test_login_page_is_reachable_by_guests(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('name="usu_nick"', false)
            ->assertSee('name="password"', false);
    }

    public function test_dashboard_requires_authentication(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_module_routes_require_authentication(): void
    {
        $this->get('/pedido')->assertRedirect(route('login'));
        $this->post('/pedido')->assertRedirect(route('login'));
    }

    public function test_login_requires_credentials(): void
    {
        $this->from('/login')
            ->post('/login', [])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['usu_nick', 'password']);
    }
}
