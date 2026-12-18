<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontendPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_and_auth_routes_render_successfully(): void
    {
        $routes = [
            '/',
            '/items',
            '/items/1001',
            '/login',
            '/admin/login',
            '/register',
            '/forgot-password',
            '/reset-password',
        ];

        foreach ($routes as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_all_user_portal_routes_render_successfully_for_authenticated_user(): void
    {
        $user = User::factory()->create();

        $routes = [
            '/dashboard',
            '/items',
            '/items/1001',
            '/report/lost',
            '/report/found',
            '/claims',
            '/my-reports',
            '/notifications',
            '/profile',
            '/verify-email',
        ];

        foreach ($routes as $uri) {
            $this->actingAs($user)->get($uri)->assertOk();
        }
    }

    public function test_all_admin_portal_routes_render_successfully_for_authenticated_admin(): void
    {
        $admin = User::factory()->superAdmin()->create();

        $routes = [
            '/admin',
            '/admin/items',
            '/admin/claims',
            '/admin/recoveries',
            '/admin/users',
            '/admin/categories',
            '/admin/locations',
            '/admin/notifications',
            '/admin/profile',
        ];

        foreach ($routes as $uri) {
            $this->actingAs($admin)->get($uri)->assertOk();
        }
    }

    public function test_private_identifying_details_are_not_exposed_on_public_pages(): void
    {
        $this->get('/')->assertOk()->assertDontSee('Serial ending in 8K92');
        $this->get('/items')->assertOk()->assertDontSee('Serial ending in 8K92');

        $response = $this->get('/items/1001');
        $response->assertOk();
        $response->assertSee('Silver 14-inch Laptop in Charcoal Sleeve');
        $response->assertDontSee('Serial ending in 8K92');
    }
}
