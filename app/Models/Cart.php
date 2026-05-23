<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'session_id',
        'total',
        'items_count',
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'items_count' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function addItem(int $itemId, int $quantity = 1): CartItem
    {
        $item = Item::findOrFail($itemId);
        
        // Check if item already in cart
        $cartItem = $this->items()->where('item_id', $itemId)->first();
        
        if ($cartItem) {
            // Update quantity
            $cartItem->update([
                'quantity' => $cartItem->quantity + $quantity,
                'subtotal' => ($cartItem->quantity + $quantity) * $cartItem->price,
            ]);
        } else {
            // Add new item
            $cartItem = $this->items()->create([
                'item_id' => $itemId,
                'quantity' => $quantity,
                'price' => $item->price,
                'subtotal' => $quantity * $item->price,
            ]);
        }
        
        $this->updateTotals();
        return $cartItem;
    }

    public function removeItem(int $cartItemId): bool
    {
        $removed = $this->items()->where('id', $cartItemId)->delete();
        $this->updateTotals();
        return $removed > 0;
    }

    public function updateItemQuantity(int $cartItemId, int $quantity): bool
    {
        if ($quantity <= 0) {
            return $this->removeItem($cartItemId);
        }

        $cartItem = $this->items()->find($cartItemId);
        if (!$cartItem) {
            return false;
        }

        $cartItem->update([
            'quantity' => $quantity,
            'subtotal' => $quantity * $cartItem->price,
        ]);

        $this->updateTotals();
        return true;
    }

    public function updateTotals(): void
    {
        $this->items_count = $this->items()->sum('quantity');
        $this->total = $this->items()->sum('subtotal');
        $this->save();
    }

    public function clear(): void
    {
        $this->items()->delete();
        $this->items_count = 0;
        $this->total = 0;
        $this->save();
    }
}
