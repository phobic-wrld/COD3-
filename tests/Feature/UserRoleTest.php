<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserRoleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Seed users
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);
        User::factory()->create([
            'name' => 'Client User',
            'email' => 'client@example.com',
            'password' => bcrypt('client123'),
            'role' => 'client',
        ]);
    }
    
    public function test_admin_can_login_and_access_admin_dashboard()
    {
        $response = $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'admin123',
        ]);
        $response->assertRedirect('/admin/dashboard');

        $this->actingAs(User::where('email', 'admin@example.com')->first())
            ->get('/admin/dashboard')
            ->assertStatus(200)
            ->assertSee('Admin Dashboard');
    }

    public function test_client_can_login_and_access_client_dashboard()
    {
        $response = $this->post('/login', [
            'email' => 'client@example.com',
            'password' => 'client123',
        ]);
        $response->assertRedirect('/client/dashboard');

        $this->actingAs(User::where('email', 'client@example.com')->first())
            ->get('/client/dashboard')
            ->assertStatus(200)
            ->assertSee('Client Dashboard');
    }

    public function test_admin_cannot_access_client_dashboard()
    {
        $this->actingAs(User::where('email', 'admin@example.com')->first())
            ->get('/client/dashboard')
            ->assertStatus(403);
    }

    public function test_client_cannot_access_admin_dashboard()
    {
        $this->actingAs(User::where('email', 'client@example.com')->first())
            ->get('/admin/dashboard')
            ->assertStatus(403);
    }

    public function test_guest_cannot_access_dashboard()
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/client/dashboard')->assertRedirect('/login');
    }
}
