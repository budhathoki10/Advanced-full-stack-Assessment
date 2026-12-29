<?php

namespace Tests\Feature\Auth;

use App\Enums\UserRole;
use App\Models\TravelAgency;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, string> */
    private function customerData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Asha Tamang',
            'email' => 'Asha@Example.test',
            'phone' => '9812345678',
            'password' => 'Secret123',
            'password_confirmation' => 'Secret123',
        ], $overrides);
    }

    /** @return array<string, string> */
    private function agentData(array $overrides = []): array
    {
        return $this->customerData(array_merge([
            'name' => 'Bikash Rai',
            'email' => 'bikash@example.test',
            'agency_name' => 'Rai Mountain Treks',
            'agency_email' => 'info@raitreks.test',
            'agency_phone' => '9801234567',
            'agency_city' => 'Pokhara',
            'agency_country' => 'Nepal',
        ], $overrides));
    }

    public function test_registration_pages_render_for_guests(): void
    {
        $this->get('/register')->assertOk()->assertSee('Create your traveller account');
        $this->get('/register/agent')->assertOk()->assertSee('Register your agency');
        $this->get('/login')->assertOk()->assertSee('Welcome back');
    }

    public function test_customer_can_register_and_lands_on_the_customer_dashboard(): void
    {
        $response = $this->post('/register', $this->customerData());

        $response->assertRedirect(route('customer.dashboard'));
        $this->assertAuthenticated();

        $user = User::firstWhere('email', 'asha@example.test');
        $this->assertNotNull($user, 'email should be stored lower-cased');
        $this->assertSame(UserRole::Customer, $user->role);
        $this->assertNull($user->agency);
        $this->get(route('customer.dashboard'))->assertOk()->assertSee('Asha Tamang');
    }

    public function test_password_is_stored_hashed(): void
    {
        $this->post('/register', $this->customerData());

        $stored = User::firstWhere('email', 'asha@example.test')->password;
        $this->assertNotSame('Secret123', $stored);
        $this->assertTrue(Hash::check('Secret123', $stored));
    }

    public function test_agent_registration_creates_the_user_and_their_agency(): void
    {
        $response = $this->post('/register/agent', $this->agentData());

        $response->assertRedirect(route('agent.dashboard'));
        $this->assertAuthenticated();

        $user = User::firstWhere('email', 'bikash@example.test');
        $this->assertSame(UserRole::Agent, $user->role);
        $this->assertSame('Rai Mountain Treks', $user->agency->name);
        $this->assertSame('rai-mountain-treks', $user->agency->slug);
        $this->assertSame('info@raitreks.test', $user->agency->email);
        $this->assertSame('Pokhara', $user->agency->city);
        $this->get(route('agent.dashboard'))->assertOk()->assertSee('Rai Mountain Treks');
    }

    public function test_a_request_cannot_choose_its_own_role(): void
    {
        $this->post('/register', $this->customerData(['role' => 'agent']));

        $this->assertSame(UserRole::Customer, User::firstWhere('email', 'asha@example.test')->role);
        $this->assertSame(0, TravelAgency::count());
    }

    public function test_invalid_registration_is_rejected_with_errors(): void
    {
        $this->post('/register', [
            'name' => '',
            'email' => 'not-an-email',
            'password' => 'short',
            'password_confirmation' => 'different',
        ])->assertSessionHasErrors(['name', 'email', 'password']);

        $this->assertGuest();
        $this->assertSame(0, User::count());
    }

    #[DataProvider('weakPasswords')]
    public function test_weak_passwords_are_rejected(string $password): void
    {
        $this->post('/register', $this->customerData([
            'password' => $password,
            'password_confirmation' => $password,
        ]))->assertSessionHasErrors('password');

        $this->assertSame(0, User::count());
    }

    public function test_registration_requires_exactly_ten_phone_digits(): void
    {
        $this->post('/register', $this->customerData(['phone' => '981234567']))
            ->assertSessionHasErrors('phone');

        $this->post('/register', $this->customerData(['phone' => '98123456789']))
            ->assertSessionHasErrors('phone');

        $this->post('/register/agent', $this->agentData(['agency_phone' => '980123456']))
            ->assertSessionHasErrors('agency_phone');

        $this->post('/register/agent', $this->agentData(['agency_phone' => '98012345678']))
            ->assertSessionHasErrors('agency_phone');

        $this->assertSame(0, User::count());
    }

    /** @return array<string, array{string}> */
    public static function weakPasswords(): array
    {
        return [
            'too short' => ['Ab1'],
            'no number' => ['Abcdefghij'],
            'no uppercase' => ['abcdefgh1'],
            'no lowercase' => ['ABCDEFGH1'],
        ];
    }

    public function test_duplicate_email_is_rejected_regardless_of_case(): void
    {
        User::factory()->create(['email' => 'asha@example.test']);

        $this->post('/register', $this->customerData(['email' => 'ASHA@example.test']))
            ->assertSessionHasErrors('email');

        $this->assertSame(1, User::count());
    }

    public function test_agent_registration_requires_agency_details(): void
    {
        $this->post('/register/agent', $this->agentData(['agency_name' => '', 'agency_email' => '']))
            ->assertSessionHasErrors(['agency_name', 'agency_email']);

        $this->assertSame(0, User::count());
        $this->assertSame(0, TravelAgency::count());
    }

    public function test_agency_names_must_be_unique(): void
    {
        TravelAgency::factory()->create(['name' => 'Rai Mountain Treks']);
        $users = User::count();

        $this->post('/register/agent', $this->agentData())->assertSessionHasErrors('agency_name');

        $this->assertSame($users, User::count());
    }

    public function test_agent_account_is_rolled_back_when_the_agency_cannot_be_saved(): void
    {
        TravelAgency::creating(function () {
            throw new \RuntimeException('agency insert failed');
        });
        $this->withoutExceptionHandling();

        try {
            $this->post('/register/agent', $this->agentData());
            $this->fail('The agency failure should have surfaced.');
        } catch (\RuntimeException) {
            // expected
        }

        $this->assertSame(0, User::count());
        $this->assertGuest();
    }

    public function test_agency_slug_gets_a_numeric_suffix_when_taken(): void
    {
        TravelAgency::factory()->create(['name' => 'Someone Else', 'slug' => 'rai-mountain-treks']);

        $this->post('/register/agent', $this->agentData())->assertRedirect(route('agent.dashboard'));

        $this->assertSame('rai-mountain-treks-2', User::firstWhere('email', 'bikash@example.test')->agency->slug);
    }

    public function test_signed_in_users_are_sent_away_from_guest_pages(): void
    {
        $agent = User::factory()->agent()->create();
        $customer = User::factory()->customer()->create();

        $this->actingAs($agent)->get('/login')->assertRedirect(route('agent.dashboard'));
        $this->actingAs($agent)->get('/register')->assertRedirect(route('agent.dashboard'));
        $this->actingAs($customer)->get('/register/agent')->assertRedirect(route('customer.dashboard'));
    }

    public function test_forms_without_a_csrf_token_are_refused(): void
    {
        // The framework test client skips CSRF by default; turn it back on for this request.
        $this->app->instance('env', 'production');

        $this->post('/register', $this->customerData())->assertStatus(419);
        $this->assertSame(0, User::count());
    }
}
