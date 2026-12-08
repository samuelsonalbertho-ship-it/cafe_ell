<?php

namespace App\Events;

use App\Models\Transaksi;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PesananBaru implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public string $no_meja;
    public string|int|float $total;

    public function __construct(Transaksi $transaksi)
    {
        $this->no_meja = (string) ($transaksi->no_meja ?? '-');
        $this->total = $transaksi->total_akhir ?? 0;
    }

    public function broadcastOn(): Channel
    {
        return new Channel('kasir');
    }

    public function broadcastAs(): string
    {
        return 'pesanan.baru';
    }
}