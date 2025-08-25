<?php

namespace App\Livewire;

use App\Models\CartItem;
use App\Models\Category;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class Home extends Component
{
    public $products;
    public $categories;
    public $selectedCategory = null;
    public $search = '';
    public $cartItemsCount = 0;
    public $wishlistCount = 0;

    public function mount()
    {
        $this->categories = Category::all();
        $this->loadProducts();
        $this->updateCartCount();
        $this->updateWishlistCount();
    }

    public function updatedSearch()
    {
        $this->loadProducts();
    }

    public function filterByCategory($categoryId)
    {
        $this->selectedCategory = $categoryId;
        $this->loadProducts();
    }

    public function loadProducts()
    {
        $query = Product::query();

        if (!is_null($this->selectedCategory) && $this->selectedCategory !== 'all') {
            $query->where('category_id', $this->selectedCategory);
        }

        if (!empty($this->search)) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        // Eager load wishlist status for authenticated users
        $this->products = $query->when(Auth::check(), function ($query) {
            $query->with(['wishlist' => function($query) {
                $query->where('user_id', Auth::id());
            }]);
        })
        ->latest()
        ->get()
        ->each(function ($product) {
            // Add computed property for wishlist status
            if (Auth::check()) {
                $product->isInWishlist = $product->wishlist->isNotEmpty();
            }
        });
    }

    public function addToCart($productId)
    {
        if (!Auth::check()) {
            $this->dispatch('cartError',
                message: "You must be logged in to add items to cart"
            );
            return redirect()->route('login');
        }

        $product = Product::findOrFail($productId);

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

        $this->updateCartCount();

        $this->dispatch('cartUpdated',
            message: $message
        );
    }

    public function toggleWishlist($productId)
    {
        if (!Auth::check()) {
            $this->dispatch('wishlistError',
                message: "You must be logged in to manage wishlist"
            );
            return redirect()->route('login');
        }

        $product = Product::findOrFail($productId);
        $wishlistItem = Wishlist::where([
            'user_id' => Auth::id(),
            'product_id' => $productId
        ])->first();

        if ($wishlistItem) {
            $wishlistItem->delete();
            $message = "Removed {$product->name} from wishlist";
            $action = 'removed';
        } else {
            Wishlist::create([
                'user_id' => Auth::id(),
                'product_id' => $productId
            ]);
            $message = "Added {$product->name} to wishlist";
            $action = 'added';
        }

        // Update the wishlist count
        $this->updateWishlistCount();

        // Reload products to update wishlist status
        $this->loadProducts();

        // Dispatch events
        $this->dispatch('wishlistUpdated',
            message: $message,
            action: $action,
            product: $product
        );
    }

    #[On('cartUpdated')]
    public function updateCartCount()
    {
        $this->cartItemsCount = Auth::check() ?
            CartItem::where('user_id', Auth::id())->count() : 0;
    }

    #[On('wishlistUpdated')]
    public function updateWishlistCount()
    {
        $this->wishlistCount = Auth::check() ?
            Wishlist::where('user_id', Auth::id())->count() : 0;
    }

    public function render()
    {
        return view('livewire.home');
    }
}
