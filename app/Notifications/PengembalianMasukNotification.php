<?php

namespace App\Notifications;

use App\Models\Pengembalian;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PengembalianMasukNotification extends Notification
{
    use Queueable;

    public function __construct(public Pengembalian $pengembalian) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $laporan = $this->pengembalian->laporan;

        return [
            'pengembalian_id' => $this->pengembalian->id,
            'return_code' => $this->pengembalian->return_code,
            'laporan_id' => $laporan->id,
            'report_code' => $laporan->report_code,
            'item_name' => $laporan->barang->item_name,
            'finder_name' => $this->pengembalian->user->name,
            'message' => "{$this->pengembalian->user->name} mengajukan pengembalian untuk {$laporan->barang->item_name} ({$laporan->report_code}).",
        ];
    }
}
