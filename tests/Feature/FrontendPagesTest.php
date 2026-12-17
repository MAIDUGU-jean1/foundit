<?php

namespace Tests\Feature;

use Tests\TestCase;

class FrontendPagesTest extends TestCase
{
    public function test_all_public_and_auth_routes_render_successfully(): void
    {
        $routes = [
            '/',
            '/login',
            '/register',
            '/forgot-password',
            '/reset-password',
            '/verify-email',
        ];

        foreach ($routes as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_all_user_portal_routes_render_successfully(): void
    {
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
        ];

        foreach ($routes as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_all_admin_portal_routes_render_successfully(): void
    {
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
            $this->get($uri)->assertOk();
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
