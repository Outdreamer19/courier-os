<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;

/**
 * The standard reset link, with the user's real email in the URL.
 *
 * The broker keys reset tokens by User::getEmailForPasswordReset(), which is
 * per courier. The link itself must still carry the plain address, because the
 * reset form looks the user up by it.
 */
class ResetPasswordLink extends ResetPassword
{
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
}
