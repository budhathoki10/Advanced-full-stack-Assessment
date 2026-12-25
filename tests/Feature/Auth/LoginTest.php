<?php

namespace Tests\Feature\Auth;

use App\Models\TravelAgency;
use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_logs_in_and_is_sent_to_the_customer_dashboard(): void
    {
        $user = User::factory()->customer()->create(['email' => 'cust@example.test']);

        $this->post('/login', ['email' => 'cust@example.test', 'password' => 'password'])
            ->assertRedirect(route('customer.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_agent_logs_in_and_is_sent_to_the_agent_dashboard(): void
    {
        $agency = TravelAgency::factory()->create();

        $this->post('/login', ['email' => $agency->owner->email, 'password' => 'password'])
            ->assertRedirect(route('agent.dashboard'));

        $this->assertAuthenticatedAs($agency->owner);
    }

    public function test_email_is_matched_case_insensitively(): void
    {
        User::factory()->create(['email' => 'cust@example.test']);

        $this->post('/login', ['email' => ' CUST@Example.test ', 'password' => 'password'])
            ->assertRedirect(route('customer.dashboard'));
    }

    public function test_login_returns_to_the_page_the_user_originally_asked_for(): void
    {
        $agency = TravelAgency::factory()->create();

        $this->get('/agent/dashboard')->assertRedirect(route('login'));

        $this->post('/login', ['email' => $agency->owner->email, 'password' => 'password'])
            ->assertRedirect(route('agent.dashboard'));
    }

    public function test_session_id_changes_on_login(): void
    {
        User::factory()->create(['email' => 'cust@example.test']);

        $this->get('/login');
        $before = session()->getId();

        $this->post('/login', ['email' => 'cust@example.test', 'password' => 'password']);

        $this->assertNotSame($before, session()->getId());
    }

    public function test_wrong_password_and_unknown_email_get_the_same_error(): void
    {
        User::factory()->create(['email' => 'cust@example.test']);

        $this->from('/login')->post('/login', ['email' => 'cust@example.test', 'password' => 'nope'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');
        $wrongPasswordMessage = session('errors')->first('email');

        $this->from('/login')->post('/login', ['email' => 'ghost@example.test', 'password' => 'nope'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertSame($wrongPasswordMessage, session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_login_requires_email_and_password(): void
    {
        $this->post('/login', [])->assertSessionHasErrors(['email', 'password']);
    }

    public function test_repeated_failures_lock_the_login_out(): void
    {
        Event::fake([Lockout::class]);
        User::factory()->create(['email' => 'cust@example.test']);

        foreach (range(1, 5) as $attempt) {
            $this->post('/login', ['email' => 'cust@example.test', 'password' => 'wrong']);
        }

        // The sixth attempt is blocked even with the right password.
        $this->post('/login', ['email' => 'cust@example.test', 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        Event::assertDispatched(Lockout::class);

        RateLimiter::clear('cust@example.test|127.0.0.1');
    }

    public function test_user_can_log_out_and_the_session_is_invalidated(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/logout')->assertRedirect('/');

        $this->assertGuest();
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_logout_requires_a_post_and_a_signed_in_user(): void
    {
        $this->get('/logout')->assertStatus(405);
        $this->post('/logout')->assertRedirect(route('login'));
    }

    public function test_dashboard_forwards_each_role_to_its_own_area(): void
    {
        $this->actingAs(User::factory()->agent()->create())->get('/dashboard')
            ->assertRedirect(route('agent.dashboard'));

        $this->actingAs(User::factory()->customer()->create())->get('/dashboard')
            ->assertRedirect(route('customer.dashboard'));
    }
}
