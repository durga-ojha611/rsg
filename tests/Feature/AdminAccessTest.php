<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_cannot_access_admin(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'customer']))->get('/admin')->assertForbidden();
    }

    public function test_admin_can_access_dashboard_and_products(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Dashboard');
        $this->actingAs($admin)->get('/admin/products')->assertOk()->assertSee('Products');
    }
}
