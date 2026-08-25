<?php

namespace App\Notifications;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Notifications\Notification;

class PaymentStatusUpdatedNotification extends Notification
{
    public function __construct(
        public Order $order,
        public Payment $payment,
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
            'paid' => 'Pembayaran Berhasil',
            'failed' => 'Pembayaran Gagal',
            'expired' => 'Pembayaran Kedaluwarsa',
            default => 'Status Pembayaran Diperbarui',
        };

        $message = match ($this->newStatus) {
            'paid' => 'Pembayaran untuk pesanan '
                .$this->order->order_number
                .' telah berhasil diterima.',

            'failed' => 'Pembayaran untuk pesanan '
                .$this->order->order_number
                .' gagal diproses.',

            'expired' => 'Pembayaran untuk pesanan '
                .$this->order->order_number
                .' telah kedaluwarsa.',

            default => 'Status pembayaran pesanan '
                .$this->order->order_number
                .' telah diperbarui.',
        };

        return [
            'kind' => 'payment_status_updated',

            'order_id' => $this->order->id,
            'order_number' => $this->order->order_number,

            'payment_id' => $this->payment->id,
            'payment_code' => $this->payment->payment_code,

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