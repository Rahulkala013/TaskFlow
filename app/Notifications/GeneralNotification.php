<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class GeneralNotification extends Notification
{
    use Queueable;

    protected $title;
    protected $desc;
    protected $icon;
    protected $color;

    /**
     * Create a new notification instance.
     */
    public function __construct(string $title, string $desc, string $icon = 'bell', string $color = 'blue')
    {
        $this->title = $title;
        $this->desc = $desc;
        $this->icon = $icon;
        $this->color = $color;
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
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'desc'  => $this->desc,
            'icon'  => $this->icon,
            'color' => $this->color,
        ];
    }
}
