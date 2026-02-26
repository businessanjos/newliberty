<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NotificationSevenDayTrial extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->greeting('Oie, Liberty aqui!!')
                    ->subject('Notificação de Trial')
                    ->line('Vim te lembrar que seu teste acaba em 7 dias e a cobrança automática será feita no seu cartão de crédito após isso. Caso queira Cancelar, acesse a Plataforma, clique no seu nome de Usuário, e vá em Minha Conta para cancelar a assinatura. Se desejar alterar para o Anual, cancele o plano Mensal e, então, escolha o Anual');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
