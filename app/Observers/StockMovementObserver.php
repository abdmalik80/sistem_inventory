<?php

namespace App\Observers;

use App\Models\StockMovement;
use App\Models\Product;
use App\Models\User;
use App\Notifications\StockLowNotification;
use Illuminate\Support\Facades\Notification;

class StockMovementObserver
{
    /**
     * Handle the StockMovement "created" event.
     */
    public function created(StockMovement $movement): void
    {
        $this->applyMovement($movement);
    }

    /**
     * Handle the StockMovement "updated" event.
     */
    public function updated(StockMovement $movement): void
    {
        // When updated, recalculate by computing difference between original and current
        $original = $movement->getOriginal();

        // If original had product_id or type or quantity changed, reverse original then apply new
        if (!empty($original) && isset($original['id'])) {
            // Build a pseudo movement from original to reverse its effect
            $reverse = (object) [
                'product_id' => $original['product_id'] ?? $movement->product_id,
                'type' => $original['type'] ?? $movement->type,
                'quantity' => $original['quantity'] ?? $movement->quantity,
            ];

            $this->reverseMovement($reverse);
        }

        // Apply the new/current movement
        $this->applyMovement($movement);
    }

    /**
     * Handle the StockMovement "deleted" event.
     */
    public function deleted(StockMovement $movement): void
    {
        // Reverse the movement since it's deleted
        $this->reverseMovement($movement);
    }

    protected function applyMovement($movement): void
    {
        $product = Product::find($movement->product_id);
        if (!$product) return;

        // capture previous stock to detect crossing threshold
        $previousStock = $product->stock;

        if ($movement->type === 'in') {
            $product->increment('stock', $movement->quantity);
        } else {
            // prevent negative stock
            $new = max(0, $product->stock - $movement->quantity);
            $product->stock = $new;
            $product->save();
        }

        // After apply, check crossing threshold (<=10)
        $product->refresh();
        $currentStock = $product->stock;

        // Only notify when previous stock was >10 and now is <=10
        if ($previousStock > 10 && $currentStock <= 10) {
            // send notification to all admins
            $admins = User::where('role', 'admin')->get();
            if ($admins->isNotEmpty()) {
                Notification::send($admins, new StockLowNotification($product));
            }
        }
    }

    protected function reverseMovement($movement): void
    {
        $product = Product::find($movement->product_id);
        if (!$product) return;

        // capture previous stock to detect crossing threshold
        $previousStock = $product->stock;

        if ($movement->type === 'in') {
            // reversing an 'in' means subtracting
            $new = max(0, $product->stock - $movement->quantity);
            $product->stock = $new;
            $product->save();
        } else {
            // reversing an 'out' means adding back
            $product->increment('stock', $movement->quantity);
        }

        // After reverse, check if stock crossed to <=10 (unlikely when reversing in most cases)
        $product->refresh();
        $currentStock = $product->stock;
        if ($previousStock > 10 && $currentStock <= 10) {
            $admins = User::where('role', 'admin')->get();
            if ($admins->isNotEmpty()) {
                Notification::send($admins, new StockLowNotification($product));
            }
        }
    }
}
