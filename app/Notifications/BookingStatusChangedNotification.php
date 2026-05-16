<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class BookingStatusChangedNotification extends Notification
{
    public $booking;
    public $status;

    public function __construct($booking, $status)
    {
        $this->booking = $booking;
        $this->status  = $status;
    }

    /**
     * Channels
     */
    public function via($notifiable)
    {
        // نخزن في database فقط (Firebase انت باعثه يدوي)
        return ['database'];
    }

    /**
     * Database payload
     */
    public function toDatabase($notifiable)
    {
        return [
            'title'   => __('lang.Booking Status Updated'),
            'message' => __('lang.Your booking #:id status changed to :status', [
                'id'     => $this->booking->id,
                'status' => $this->status,
            ]),
            'type'    => 'booking',
            "booking_id"=> $this->booking->id,
            'action'  => '/bookings/' . $this->booking->id,
        ];
    }
}
