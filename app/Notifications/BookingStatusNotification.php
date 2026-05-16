<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BookingStatusNotification extends Notification
{
    use Queueable;

    protected $title;
    protected $message;
    protected $type;
    protected $action;

    public function __construct($title, $message, $type = 'info', $action = null)
    {
        $this->title   = $title;
        $this->message = $message;
        $this->type    = $type;
        $this->action  = $action;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'title'   => $this->title,
            'message' => $this->message,
            'type'    => $this->type,   // success | warning | error | info
            'action'  => $this->action, // booking_details مثلاً
        ];
    }
}
