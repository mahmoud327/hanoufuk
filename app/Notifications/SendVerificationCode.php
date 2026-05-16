<?php
namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class SendVerificationCode extends Notification
{
    public $code;

    public function __construct($code)
    {
        $this->code = $code;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('كود التفعيل لحسابك')
            ->greeting('مرحباً ' . $notifiable->name)
            ->line('كود التفعيل الخاص بك هو:')
            ->line($this->code)
            ->line('استخدم هذا الكود لتأكيد حسابك.');
    }
}
