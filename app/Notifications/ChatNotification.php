<?php
namespace App\Notifications;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
class ChatNotification extends Notification implements ShouldQueue
{
   use Queueable;
   public $to_user;
   public $message;
    /**
     * Create a new notification instance.
     */
    public function __construct($to_user,$message)
    {
        $this->to_user=$to_user;
        $this->message=$message;
    }
    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }
    /**
     * Get the mail representation of the notification.
     */

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title'=>auth()->user()->fullname,
            'body'=>$this->message,
        ];
    }
}
