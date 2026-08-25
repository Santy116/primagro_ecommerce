<?php

namespace App\Notifications;

use App\Models\Order;
use App\Models\User;
use Illuminate\Notifications\Notification;

class OrderCreatedNotification extends Notification
{
    public function __construct(
        public Order $order
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $isAdmin = $notifiable instanceof User
            && $notifiable->role === 'admin';

        if ($isAdmin) {
            return [
                'kind' => 'order_created',
                'order_id' => $this->order->id,
                'order_number' => $this->order->order_number,

                'title' => 'Pesanan Baru Masuk',

                'message' => 'Pesanan '
                    .$this->order->order_number
                    .' dari '
                    .$this->order->recipient_name
                    .' telah dibuat dan menunggu pembayaran.',

                'url' => route(
                    'admin.orders.show',
                    $this->order,
                    false
                ),

                'action_label' => 'Lihat Pesanan',
            ];
        }

        return [
            'kind' => 'order_created',
            'order_id' => $this->order->id,
            'order_number' => $this->order->order_number,

            'title' => 'Pesanan Berhasil Dibuat',

            'message' => 'Pesanan '
                .$this->order->order_number
                .' berhasil dibuat dan sedang menunggu pembayaran.',

            'url' => route(
                'pelanggan.orders.show',
                $this->order,
                false
            ),

            'action_label' => 'Lihat Pesanan',
        ];
    }
}