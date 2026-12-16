<?php

namespace App\Notifications;

use App\Notifications\Concerns\BrandsMailForTenant;
use App\Support\Tenancy\TenantConfig;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

/**
 * The standard reset link, with the user's real email in the URL.
 *
 * The broker keys reset tokens by User::getEmailForPasswordReset(), which is
 * per courier. The link itself must still carry the plain address, because the
 * reset form looks the user up by it.
 */
class ResetPasswordLink extends ResetPassword
{
    use BrandsMailForTenant;

    /**
     * Get the reset URL for the given notifiable.
     *
     * @param  mixed  $notifiable
     * @return string
     */
    protected function resetUrl($notifiable)
    {
        return url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->email,
        ], false));
    }

    /**
     * @param  mixed  $notifiable
     */
    public function toMail($notifiable): MailMessage
    {
        $notifiable->loadMissing('tenant');

        return $this->brandMailMessage(
            $this->buildMailMessage($this->resetUrl($notifiable)),
            $notifiable->tenant,
            app(TenantConfig::class),
        );
    }
}
