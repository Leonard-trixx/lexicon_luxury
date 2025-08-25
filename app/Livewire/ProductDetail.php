<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;

class ProductDetail extends Component
{
    public $product;

    public function mount($slug)
    {
        $this->product = Product::where('slug', $slug)->firstOrFail();
    }

    public function render()
    {
        return view('livewire.product-detail');
    }

    public function addToCart()
    {
        $cart = session()->get('cart', []);

        $cart[$this->product->id] = [
            'id' => $this->product->id,
            'name' => $this->product->name,
            'price' => $this->product->price,
            'image' => $this->product->image,
            'quantity' => 1
        ];

        session()->put('cart', $cart);

        session()->flash('message', 'Product added to cart.');
    }

}

