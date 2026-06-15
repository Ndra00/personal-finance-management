<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BudgetAlert extends Notification
{
    use Queueable;

    protected $category;
    protected $spent;
    protected $limit;

    public function __construct($category, $spent, $limit)
    {
        $this->category = $category;
        $this->spent = $spent;
        $this->limit = $limit;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => "Budget {$this->category} exceeded: {$this->spent} / {$this->limit}"
        ];
    }
}
