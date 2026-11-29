<?php

namespace App\Notifications;

use App\Models\DonationRegistration;
use Illuminate\Notifications\Notification;

class BookingUpdated extends Notification
{
    public function __construct(private DonationRegistration $booking) {}

    public function via(object $recipient): array
    {
        return ['database'];
    }

    public function toArray(object $recipient): array
    {
        return ['booking_id' => $this->booking->id, 'status' => $this->booking->status];
    }
}
