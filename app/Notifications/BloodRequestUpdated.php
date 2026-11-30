<?php

namespace App\Notifications;

use App\Models\BloodRequest;
use Illuminate\Notifications\Notification;

class BloodRequestUpdated extends Notification
{
    public function __construct(private BloodRequest $ticket) {}

    public function via(object $recipient): array
    {
        return ['database'];
    }

    public function toArray(object $recipient): array
    {
        return ['request_id' => $this->ticket->id, 'status' => $this->ticket->status];
    }
}
