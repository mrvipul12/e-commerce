<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{
    /**
     * Get or create cart for current user/session
     */
    private function getCart(): Cart
    {
        if (Auth::check()) {
            // For logged-in users
            $cart = Auth::user()->cart ?? Cart::create([
                'user_id' => Auth::id(),
            ]);
        } else {
            // For guests - use session
            $sessionId = session()->getId();
            $cart = Cart::where('session_id', $sessionId)->first();
            
            if (!$cart) {
                $cart = Cart::create([
                    'session_id' => $sessionId,
                ]);
            }
        }
        return $cart;
    }

    /**
     * View shopping cart
     */
    public function index(): View
    {
        $cart = $this->getCart();
        $items = $cart->items()->with('item')->get();
        
        return view('cart', [
            'cart' => $cart,
            'items' => $items,
        ]);
    }

    /**
     * Add item to cart (API)
     */
    public function add(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'quantity' => 'integer|min:1|max:100|default:1',
        ]);

        try {
            $cart = $this->getCart();
            $cartItem = $cart->addItem($request->item_id, $request->quantity ?? 1);

            return response()->json([
                'success' => true,
                'message' => 'Item added to cart!',
                'cart_count' => $cart->items_count,
                'cart_total' => $cart->total,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to add item: ' . $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Update item quantity in cart
     */
    public function update(Request $request, $cartItemId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:100',
        ]);

        try {
            $cart = $this->getCart();
            $cart->updateItemQuantity($cartItemId, $request->quantity);

            return response()->json([
                'success' => true,
                'message' => 'Cart updated!',
                'cart_count' => $cart->items_count,
                'cart_total' => $cart->total,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update cart',
            ], 400);
        }
    }

    /**
     * Remove item from cart
     */
    public function remove($cartItemId)
    {
        try {
            $cart = $this->getCart();
            $cart->removeItem($cartItemId);

            return response()->json([
                'success' => true,
                'message' => 'Item removed from cart!',
                'cart_count' => $cart->items_count,
                'cart_total' => $cart->total,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to remove item',
            ], 400);
        }
    }

    /**
     * Clear entire cart
     */
    public function clear()
    {
        try {
            $cart = $this->getCart();
            $cart->clear();

            return response()->json([
                'success' => true,
                'message' => 'Cart cleared!',
                'cart_count' => 0,
                'cart_total' => 0,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to clear cart',
            ], 400);
        }
    }

    /**
     * Get cart count (for navbar)
     */
    public function count()
    {
        $cart = $this->getCart();
        return response()->json([
            'count' => $cart->items_count,
        ]);
    }
}
