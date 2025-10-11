<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;

class VerifyEmailNotification extends Notification
{
    use Queueable;

    /**
     * Get the verification URL for the given notifiable.
     */
    protected function verificationUrl($notifiable)
    {
        // recuperation id et hash
        $id = $notifiable->getKey();
        $hash = sha1($notifiable->getEmailForVerification());

        // création url avec signature
        $temporaryUrl = URL::temporarySignedRoute(
            'verification.verify',
            Carbon::now()->addMinutes(60),
            [
                'id' => $id,
                'hash' => $hash
            ]
        );

        // extraction de la signature
        $parsedUrl = parse_url($temporaryUrl);
        parse_str($parsedUrl['query'], $queryParams);

        // construction URL front et renvoi
        $frontendUrl = config('app.frontend_url') . '/verify-email';

        return $frontendUrl . '?' . http_build_query([
            'id' => $id,
            'hash' => $hash,
            'expires' => $queryParams['expires'],
            'signature' => $queryParams['signature'],
        ]);
    }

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
        $verificationUrl = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->subject('Vérifiez votre adresse email')
            ->line('Cliquez sur le bouton ci-dessous pour vérifier votre adresse email.')
            ->line('Ca pourrait nous être utile pour mettre à jour votre mot de passe en cas d\'oublis')
            ->action('Vérifier mon email', $verificationUrl)
            ->line('Ce lien expire dans 1h.')
            ->line('Let\'s Yowl !!');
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
