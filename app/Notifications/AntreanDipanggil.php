<?php

namespace App\Notifications;

use App\Models\Antrean;
use Illuminate\Notifications\Notification;
use NotificationChannels\WebPush\WebPushChannel;
use NotificationChannels\WebPush\WebPushMessage;

class AntreanDipanggil extends Notification
{
    public function __construct(
        public Antrean $antrean
    ) {
        //
    }


    public function via(object $notifiable): array
    {
        return [
            WebPushChannel::class
        ];
    }


    public function toWebPush(
        object $notifiable,
        Notification $notification
    ): WebPushMessage {

        return (new WebPushMessage)

            ->title(
                '🔔 ' .
                $this->antrean->nomor_antrean .
                ' DIPANGGIL'
            )

            ->body(
                'Silakan menuju Pelayanan ' .
                $this->antrean->kode_layanan .
                '.'
            )

            ->data([
                'url' => route(
                    'pelanggan.status',
                    $this->antrean
                )
            ])

            ->tag(
                'antrean-' .
                $this->antrean->id
            )

            ->renotify()

            ->requireInteraction()

            ->vibrate([
                200,
                100,
                200,
                100,
                400
            ])

            ->options([
                'TTL' => 3600,
                'urgency' => 'high',
            ]);
    }
}