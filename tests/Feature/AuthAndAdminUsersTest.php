<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndAdminUsersTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_seeder_creates_super_admin_with_requested_credentials(): void
    {
        $this->seed(AdminSeeder::class);

        $admin = User::where('email', 'maidugujeandedieu600@gmail.com')->first();

        $this->assertNotNull($admin);
        $this->assertSame(UserRole::SUPER, $admin->role);
        $this->assertTrue($admin->isAdmin());
        $this->assertTrue($admin->isSuperAdmin());
        $this->assertTrue($admin->is_active);
        $this->assertTrue(Hash::check('12345678', $admin->password));
    }

    public function test_user_can_register_and_access_user_dashboard(): void
    {
        $response = $this->post('/register', [
            'name' => 'Aisha Ibrahim',
            'email' => 'aisha.ibrahim@university.edu',
            'phone' => '+234 803 000 1111',
            'department' => 'Computer Science',
            'student_id' => 'CSC/2025/0012',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ]);

        $response->assertRedirect(route('user.dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'aisha.ibrahim@university.edu',
            'role' => 'USER',
            'is_active' => 1,
        ]);
    }

    public function test_user_login_redirects_to_user_dashboard_and_blocks_admin_portal(): void
    {
        $user = User::factory()->create([
            'email' => 'student@university.edu',
            'password' => Hash::make('password123'),
        ]);

        $this->post('/login', [
            'email' => 'student@university.edu',
            'password' => 'password123',
        ])->assertRedirect(route('user.dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->get('/admin')->assertForbidden();
        $this->get('/admin/users')->assertForbidden();
    }

    public function test_deactivated_user_cannot_log_in(): void
    {
        User::factory()->inactive()->create([
            'email' => 'blocked@university.edu',
            'password' => Hash::make('password123'),
        ]);

        $this->post('/login', [
            'email' => 'blocked@university.edu',
            'password' => 'password123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_seeded_super_admin_can_log_in_via_admin_login_and_standard_login(): void
    {
        $this->seed(AdminSeeder::class);

        $this->post('/admin/login', [
            'email' => 'maidugujeandedieu600@gmail.com',
            'password' => '12345678',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();
        $this->get('/admin')->assertOk();

        $this->post('/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest();

        // Also redirects to admin dashboard when signing in from /login
        $this->post('/login', [
            'email' => 'maidugujeandedieu600@gmail.com',
            'password' => '12345678',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_ordinary_user_cannot_log_in_through_admin_login(): void
    {
        User::factory()->create([
            'email' => 'regular@university.edu',
            'password' => Hash::make('password123'),
        ]);

        $this->post('/admin/login', [
            'email' => 'regular@university.edu',
            'password' => 'password123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_can_fetch_search_filter_and_toggle_database_users(): void
    {
        $this->seed(AdminSeeder::class);
        $admin = User::where('email', 'maidugujeandedieu600@gmail.com')->firstOrFail();

        $samuel = User::factory()->create([
            'name' => 'Samuel Adeyemi',
            'email' => 'samuel@university.edu',
            'department' => 'Computer Science',
            'student_id' => 'CSC/2023/0418',
            'is_active' => true,
        ]);

        $fatima = User::factory()->inactive()->create([
            'name' => 'Fatima Yusuf',
            'email' => 'fatima@university.edu',
            'department' => 'Biochemistry',
            'student_id' => 'BCH/2023/0611',
        ]);

        // Search by name
        $this->actingAs($admin)
            ->get('/admin/users?q=Samuel')
            ->assertOk()
            ->assertSee('Samuel Adeyemi')
            ->assertDontSee('Fatima Yusuf');

        // Search by department
        $this->actingAs($admin)
            ->get('/admin/users?q=Biochemistry')
            ->assertOk()
            ->assertSee('Fatima Yusuf')
            ->assertDontSee('Samuel Adeyemi');

        // Filter by INACTIVE status
        $this->actingAs($admin)
            ->get('/admin/users?status=INACTIVE')
            ->assertOk()
            ->assertSee('Fatima Yusuf')
            ->assertDontSee('Samuel Adeyemi');

        // Toggle active status persists to DB
        $this->actingAs($admin)
            ->patch(route('admin.users.toggle-status', $samuel))
            ->assertRedirect();

        $this->assertFalse($samuel->fresh()->is_active);
    }
}

