<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;

class AlumniResetPassword extends ResetPassword
{
    protected function resetUrl($notifiable): string
    {
        return url(route('alumni.password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));
    }
}
