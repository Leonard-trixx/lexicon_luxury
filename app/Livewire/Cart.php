<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;

class Cart extends Component
{
    public $cartItems = [];
    public $cartTotal = 0;

    public function mount()
    {
        $this->loadCartItems();
    }

    public function loadCartItems()
    {
        if (Auth::check()) {
            $this->cartItems = Auth::user()->cartItems()
                ->with('product')
                ->get()
                ->map(function ($item) {
                    return [
                        'id' => $item->product_id,
                        'product_id' => $item->product_id,
                        'name' => $item->product->name,
                        'price' => $item->product->price,
                        'image' => $item->product->image,
                        'quantity' => $item->quantity,
                        'row_total' => $item->product->price * $item->quantity
                    ];
                })->toArray();

            $this->calculateTotal();
        }
    }

    public function increaseQty($productId)
    {
        if (!Auth::check()) {
            $this->dispatch('cartError', message: "Please login to update cart");
            return;
        }

        $cartItem = CartItem::where([
            'user_id' => Auth::id(),
            'product_id' => $productId
        ])->first();

        if ($cartItem) {
            $cartItem->increment('quantity');
            $this->dispatch('cartUpdated', message: "Quantity updated");
            $this->loadCartItems();
        }
    }

    public function decreaseQty($productId)
    {
        if (!Auth::check()) {
            $this->dispatch('cartError', message: "Please login to update cart");
            return;
        }

        $cartItem = CartItem::where([
            'user_id' => Auth::id(),
            'product_id' => $productId
        ])->first();

        if ($cartItem) {
            if ($cartItem->quantity > 1) {
                $cartItem->decrement('quantity');
                $message = "Quantity updated";
            } else {
                $message = "{$cartItem->product->name} removed from cart";
                $cartItem->delete();
            }
            $this->dispatch('cartUpdated', message: $message);
            $this->loadCartItems();
        }
    }

    public function removeItem($productId)
    {
        if (!Auth::check()) {
            $this->dispatch('cartError', message: "Please login to update cart");
            return;
        }

        $cartItem = CartItem::where([
            'user_id' => Auth::id(),
            'product_id' => $productId
        ])->first();

        if ($cartItem) {
            $productName = $cartItem->product->name;
            $cartItem->delete();
            $this->dispatch('cartUpdated', message: "{$productName} removed from cart");
            $this->loadCartItems();
        }
    }

    protected function calculateTotal()
    {
        $this->cartTotal = array_reduce($this->cartItems, function ($carry, $item) {
            return $carry + ($item['price'] * $item['quantity']);
        }, 0);
    }

    public function render()
    {
        return view('livewire.cart');
    }
}
