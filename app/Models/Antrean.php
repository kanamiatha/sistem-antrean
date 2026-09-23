<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use NotificationChannels\WebPush\HasPushSubscriptions;

class Antrean extends Model
{
    use Notifiable;
    use HasPushSubscriptions;

    protected $fillable = [
        'id_pelanggan',
        'nama',
        'telepon',
        'alamat',
        'keperluan',
        'kode_layanan',
        'keterangan',
        'nomor_urut',
        'nomor_antrean',
        'status',
        'tanggal_antrean',
    ];
}
