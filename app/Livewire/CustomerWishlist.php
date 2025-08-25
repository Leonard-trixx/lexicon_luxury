<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Wishlist;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Collection;

class CustomerWishlist extends Component
{
    public Collection $wishlistProducts;
    public int $wishlistCount = 0;
    public bool $isLoading = true;
    public bool $hasError = false;

    protected $listeners = [
        'wishlistUpdated' => 'loadWishlist',
        'cartUpdated' => '$refresh',
        'updateWishlistCount' => 'updateWishlistCount'
    ];

    public function mount()
    {
        $this->wishlistProducts = collect();
        $this->loadWishlist();
    }

    /**
     * Load wishlist items for the authenticated user
     */
    public function loadWishlist()
    {
        try {
            $this->isLoading = true;
            $this->hasError = false;

            $this->wishlistProducts = Wishlist::with('product.category')
                ->where('user_id', Auth::id())
                ->get();

            $this->wishlistCount = $this->wishlistProducts->count();
        } catch (\Exception $e) {
            $this->hasError = true;
            $this->wishlistProducts = collect();
            $this->wishlistCount = 0;
        } finally {
            $this->isLoading = false;
        }
    }

    /**
     * Remove product from wishlist
     */
    public function removeFromWishlist($productId)
    {
        try {
            Wishlist::where('user_id', Auth::id())
                ->where('product_id', $productId)
                ->delete();

            $this->loadWishlist();
        } catch (\Exception $e) {
            $this->hasError = true;
        }
    }

    /**
     * Add wishlist item to cart
     */
    public function addToCart($productId)
    {
        $this->isLoading = true;

        try {
            if (!Auth::check()) {
                $this->dispatch(
                    'notify',
                    type: 'warning',
                    message: 'Please login to add items to cart'
                );
                return redirect()->route('login');
            }

            $product = Product::withTrashed()->find($productId);

            if (!$product) {
                $this->dispatch(
                    'notify',
                    type: 'error',
                    message: 'Product not found'
                );
                return;
            }

            // Add or update cart item
            $existingItem = CartItem::where([
                'user_id' => Auth::id(),
                'product_id' => $productId
            ])->first();

            if ($existingItem) {
                $existingItem->increment('quantity');
                $message = "Increased quantity of {$product->name} in cart";
            } else {
                CartItem::create([
                    'user_id' => Auth::id(),
                    'product_id' => $productId,
                    'quantity' => 1
                ]);
                $message = "Added {$product->name} to cart";
            }

            $this->dispatch(
                'notify',
                type: 'success',
                message: $message
            );

            $this->emit('cartUpdated');

        } catch (\Exception $e) {
            logger()->error('Add to Cart Error: ' . $e->getMessage());

            $this->dispatch(
                'notify',
                type: 'error',
                message: 'Failed to add to cart'
            );
        } finally {
            $this->isLoading = false;
        }
    }

    /**
     * Update wishlist count
     */
    public function updateWishlistCount()
    {
        $this->wishlistCount = Auth::check()
            ? Wishlist::where('user_id', Auth::id())->count()
            : 0;
    }

    public function render()
    {
        return view('livewire.customer-wishlist', [
            'wishlistProducts' => $this->wishlistProducts
        ]);
    }
}
