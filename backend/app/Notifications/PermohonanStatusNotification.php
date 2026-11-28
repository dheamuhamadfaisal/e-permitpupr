<?php

namespace App\Notifications;

use App\Models\Permohonan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PermohonanStatusNotification extends Notification
{
    use Queueable;

    public Permohonan $permohonan;
    public string $title;
    public string $message;

    public function __construct(Permohonan $permohonan, string $title, string $message)
    {
        $this->permohonan = $permohonan;
        $this->title      = $title;
        $this->message    = $message;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'permohonan_id'    => $this->permohonan->id,
            'nomor_permohonan' => $this->permohonan->nomor_permohonan,
            'status'           => $this->permohonan->status,
            'title'            => $this->title,
            'message'          => $this->message,
        ];
    }
}
