<?php

namespace Tests\Feature\Tenancy;

use App\Models\Tenant;
use App\Models\User;
use App\Notifications\ResetPasswordLink;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

/**
 * One email address may hold an account on each courier. Registration, login
 * and password reset must all resolve the account for the courier being used.
 */
class TenantScopedEmailTest extends TestCase
{
    use RefreshDatabase;

    private const EMAIL = 'shane@example.com';

    private Tenant $acme;

    private Tenant $beta;

    protected function setUp(): void
    {
        parent::setUp();

        config(['courieros.central_domain' => 'courieros.co']);

        $this->acme = Tenant::factory()->create(['subdomain' => 'acme']);
        $this->beta = Tenant::factory()->create(['subdomain' => 'beta']);
    }

    private function onCourier(Tenant $tenant, string $routeName): string
    {
        return "http://{$tenant->subdomain}.courieros.co".route($routeName, [], false);
    }

    /**
     * Clear the signed-in user and the session so the next request starts as a guest.
     * flushSession() alone leaves the guard's cached user in place.
     */
    private function startFreshRequest(): void
    {
        $this->app['auth']->forgetGuards();
        $this->flushSession();
    }

    /**
     * @return array<string, string>
     */
    private function registrationPayload(): array
    {
        return [
            'name' => 'Shane Test',
            'email' => self::EMAIL,
            'password' => 'password',
            'password_confirmation' => 'password',
            'trn' => '123456789',
            'phone' => '+1 (876) 555-0100',
            'jamaica_address' => '12 Hope Road',
            'date_of_birth' => '1990-01-15',
        ];
    }

    public function test_the_same_email_can_register_on_two_couriers(): void
    {
        $this->post($this->onCourier($this->acme, 'register.store'), $this->registrationPayload())
            ->assertSessionHasNoErrors();
        $this->startFreshRequest();

        $this->post($this->onCourier($this->beta, 'register.store'), $this->registrationPayload())
            ->assertSessionHasNoErrors();

        $accounts = User::withoutGlobalScope('tenant')->where('email', self::EMAIL)->pluck('tenant_id')->all();
        sort($accounts);

        $this->assertSame([$this->acme->id, $this->beta->id], $accounts);
    }

    public function test_the_same_email_is_still_blocked_twice_on_one_courier(): void
    {
        $this->post($this->onCourier($this->acme, 'register.store'), $this->registrationPayload());
        $this->startFreshRequest();

        $this->post($this->onCourier($this->acme, 'register.store'), $this->registrationPayload())
            ->assertSessionHasErrors('email');
    }

    public function test_login_on_each_courier_signs_in_that_couriers_account(): void
    {
        $acmeUser = User::factory()->create([
            'tenant_id' => $this->acme->id,
            'email' => self::EMAIL,
            'password' => 'acme-password-1',
        ]);
        $betaUser = User::factory()->create([
            'tenant_id' => $this->beta->id,
            'email' => self::EMAIL,
            'password' => 'beta-password-2',
        ]);

        $this->post($this->onCourier($this->acme, 'login'), [
            'email' => self::EMAIL,
            'password' => 'acme-password-1',
        ]);
        $this->assertAuthenticatedAs($acmeUser);
        $this->startFreshRequest();

        $this->post($this->onCourier($this->beta, 'login'), [
            'email' => self::EMAIL,
            'password' => 'beta-password-2',
        ]);
        $this->assertAuthenticatedAs($betaUser);
    }

    public function test_a_password_reset_on_one_courier_leaves_the_other_courier_alone(): void
    {
        Notification::fake();

        $acmeUser = User::factory()->create([
            'tenant_id' => $this->acme->id,
            'email' => self::EMAIL,
            'password' => 'acme-password-1',
        ]);
        $betaUser = User::factory()->create([
            'tenant_id' => $this->beta->id,
            'email' => self::EMAIL,
            'password' => 'beta-password-2',
        ]);

        $this->post($this->onCourier($this->acme, 'password.email'), ['email' => self::EMAIL]);
        $this->startFreshRequest();
        // A second courier asking for a reset must not cancel the first one.
        $this->post($this->onCourier($this->beta, 'password.email'), ['email' => self::EMAIL]);
        $this->startFreshRequest();

        Notification::assertSentTo($acmeUser, ResetPasswordLink::class);
        Notification::assertSentTo($betaUser, ResetPasswordLink::class);

        /** @var ResetPasswordLink $acmeNotification */
        $acmeNotification = Notification::sent($acmeUser, ResetPasswordLink::class)->first();

        // The link must carry the plain address, because the reset form uses it.
        $mail = $acmeNotification->toMail($acmeUser);
        parse_str((string) parse_url($mail->actionUrl, PHP_URL_QUERY), $query);
        $this->assertSame(self::EMAIL, $query['email']);

        $this->startFreshRequest();
        $this->post($this->onCourier($this->acme, 'password.update'), [
            'token' => $acmeNotification->token,
            'email' => self::EMAIL,
            'password' => 'new-acme-password-1',
            'password_confirmation' => 'new-acme-password-1',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('new-acme-password-1', $acmeUser->fresh()->password));
        $this->assertTrue(Hash::check('beta-password-2', $betaUser->fresh()->password));
    }
}
