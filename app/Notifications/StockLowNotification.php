<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;
use Illuminate\Notifications\Messages\MailMessage;

class StockLowNotification extends Notification
{
    use Queueable;

    protected $product;

    public function __construct($product)
    {
        $this->product = $product;
    }

    public function via($notifiable)
    {
        // Use database channel; mail will be used if mail is configured
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'product_id' => $this->product->id,
            'sku' => $this->product->sku,
            'name' => $this->product->name,
            'stock' => $this->product->stock,
            'message' => "Stok produk '{$this->product->name}' rendah ({$this->product->stock} pcs).",
        ];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('Peringatan: Stok Produk Rendah')
                    ->line("Stok produk '{$this->product->name}' saat ini rendah ({$this->product->stock} pcs).")
                    ->action('Lihat Produk', url('/products'))
                    ->line('Silakan lakukan pengisian stok jika diperlukan.');
    }
}
