<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    public $token;

    public function __construct($token)
    {
        $this->token = $token;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

public function toMail($notifiable)
{
    $url = url(config('app.url').route('password.reset', $this->token, false));

    return (new MailMessage)
        ->subject('Permintaan Reset Password - Arabic Amiyah')
        ->greeting('Halo, ' . $notifiable->name . '!') // Menyapa nama user
        ->line('Kami menerima permintaan untuk mereset password akun Anda.')
        ->action('Reset Password', $url)
        ->line('Jika Anda tidak merasa melakukan permintaan ini, mohon abaikan email ini.')
        ->salutation('Salam hangat, Tim Arabic Amiyah'); // Penutup yang rapi
}
}