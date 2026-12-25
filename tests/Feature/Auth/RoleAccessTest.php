<?php

namespace Tests\Feature\Auth;

use App\Models\TravelAgency;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_from_every_protected_route(): void
    {
        foreach (['/dashboard', '/agent/dashboard', '/customer/dashboard'] as $path) {
            $this->get($path)->assertRedirect(route('login'));
        }
    }

    public function test_agent_can_open_the_agent_area_but_not_the_customer_area(): void
    {
        $agency = TravelAgency::factory()->create();

        $this->actingAs($agency->owner)->get('/agent/dashboard')->assertOk()->assertSee($agency->name);
        $this->actingAs($agency->owner)->get('/customer/dashboard')->assertForbidden();
    }

    public function test_customer_can_open_the_customer_area_but_not_the_agent_area(): void
    {
        $customer = User::factory()->customer()->create();

        $this->actingAs($customer)->get('/customer/dashboard')->assertOk()->assertSee($customer->name);
        $this->actingAs($customer)->get('/agent/dashboard')->assertForbidden();
    }

    public function test_an_agent_without_an_agency_is_refused_the_agent_dashboard(): void
    {
        $this->actingAs(User::factory()->agent()->create())->get('/agent/dashboard')->assertForbidden();
    }

    public function test_role_middleware_accepts_a_list_and_rejects_unknown_roles(): void
    {
        Route::middleware(['web', 'auth', 'role:agent,customer'])->get('/_either', fn () => 'ok');
        Route::middleware(['web', 'auth', 'role:admin'])->get('/_admin', fn () => 'ok');

        $customer = User::factory()->customer()->create();

        $this->actingAs($customer)->get('/_either')->assertOk();
        $this->actingAs($customer)->get('/_admin')->assertForbidden();
    }

    public function test_every_agent_and_customer_route_is_protected_by_auth_and_role(): void
    {
        $checked = 0;

        foreach (Route::getRoutes() as $route) {
            $prefix = explode('/', $route->uri())[0];

            if (! in_array($prefix, ['agent', 'customer'], true)) {
                continue;
            }

            $middleware = $route->gatherMiddleware();
            $this->assertContains('auth', $middleware, $route->uri().' must require login');
            $this->assertContains('role:'.$prefix, $middleware, $route->uri().' must require the '.$prefix.' role');
            $checked++;
        }

        $this->assertGreaterThan(0, $checked);
    }
}
