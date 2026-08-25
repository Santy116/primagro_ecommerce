<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Notifications\Notification;
use App\Models\Transaction;
use App\Services\ActivityLogger;

class OrderStatusUpdatedNotification extends Notification
{
    public function __construct(
        public Order $order,
        public string $oldStatus,
        public string $newStatus
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $title = match ($this->newStatus) {
            'diproses' => 'Pesanan Sedang Diproses',
            'dikirim' => 'Pesanan Sedang Dikirim',
            'selesai' => 'Pesanan Selesai',
            'dibatalkan' => 'Pesanan Dibatalkan',
            default => 'Status Pesanan Diperbarui',
        };

        $message = match ($this->newStatus) {
            'diproses' => 'Pesanan '
                .$this->order->order_number
                .' sedang diproses.',

            'dikirim' => 'Pesanan '
                .$this->order->order_number
                .' sedang dalam proses pengiriman.',

            'selesai' => 'Pesanan '
                .$this->order->order_number
                .' telah selesai.',

            'dibatalkan' => 'Pesanan '
                .$this->order->order_number
                .' telah dibatalkan.'
                .(
                    filled($this->order->note)
                        ? ' Alasan: '.$this->order->note
                        : ''
                ),

            default => 'Status pesanan '
                .$this->order->order_number
                .' telah diperbarui.',
        };

        return [
            'kind' => 'order_status_updated',

            'order_id' => $this->order->id,
            'order_number' => $this->order->order_number,

            'old_status' => $this->oldStatus,
            'new_status' => $this->newStatus,

            'title' => $title,
            'message' => $message,

            'url' => route(
                'pelanggan.orders.show',
                $this->order,
                false
            ),

            'action_label' => 'Lihat Pesanan',
        ];
    }
}