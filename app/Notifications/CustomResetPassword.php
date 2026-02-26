<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class CustomResetPassword extends ResetPassword
{
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Recupere sua senha')
            ->greeting('Olá!')
            ->line('Você solicitou a redefinição de senha.')
            ->action('Redefinir senha', url(config('app.url') . route('password.reset', $this->token, false)))
            ->line('Se você não solicitou, ignore este e-mail.')
            ->salutation('Atenciosamente, Liberty');
    }
}
