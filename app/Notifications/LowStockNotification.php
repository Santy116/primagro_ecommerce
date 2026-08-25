<?php

namespace App\Notifications;

use App\Models\Product;
use App\Models\User;
use Illuminate\Notifications\Notification;

class LowStockNotification extends Notification
{
    public function __construct(
        public Product $product,
        public int $quantity,
        public int $minimumStock
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $isOutOfStock = $this->quantity <= 0;

        $isAdmin = $notifiable instanceof User
            && $notifiable->role === 'admin';

        return [
            'kind' => $isOutOfStock
                ? 'out_of_stock'
                : 'low_stock',

            'product_id' => $this->product->id,
            'product_name' => $this->product->name,

            'quantity' => $this->quantity,
            'minimum_stock' => $this->minimumStock,

            'title' => $isOutOfStock
                ? 'Stok Produk Habis'
                : 'Stok Produk Menipis',

            'message' => $isOutOfStock
                ? 'Stok produk '
                    .$this->product->name
                    .' telah habis.'
                : 'Stok produk '
                    .$this->product->name
                    .' tersisa '
                    .$this->quantity
                    .' dan telah mencapai batas minimum '
                    .$this->minimumStock.'.',

            'url' => $isAdmin
                ? route(
                    'admin.stocks.index',
                    [],
                    false
                )
                : route(
                    'pemilik.dashboard',
                    [],
                    false
                ),

            'action_label' => $isAdmin
                ? 'Lihat Stok'
                : 'Lihat Dashboard',
        ];
    }
}