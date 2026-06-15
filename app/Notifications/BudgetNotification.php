<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BudgetNotification extends Notification
{
    use Queueable;

    public string $message;
    public string $type;

    /**
     * Create a new notification instance.
     */
    public function __construct(string $message, string $type = 'info')
    {
        $this->message = $message;
        $this->type = $type; // info | warning | danger
    }

    /**
     * Notification channel
     */
    public function via($notifiable): array
    {
        return ['database'];
    }

    /**
     * Data stored in database
     */
    public function toDatabase($notifiable): array
    {
        return [
            'title'   => 'Peringatan Anggaran',
            'message' => $this->message,
            'type'    => $this->type,
        ];
    }
}
