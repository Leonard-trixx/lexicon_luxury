<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Category;

class ProductList extends Component
{
    public $selectedCategory = 'all';

    public function render()
    {
        $categories = Category::all();

        $products = $this->selectedCategory === 'all'
            ? Product::latest()->get()
            : Product::where('category_id', $this->selectedCategory)->latest()->get();

        return view('livewire.product-list', compact('products', 'categories'));
    }

    public function filterBy($categoryId)
    {
        $this->selectedCategory = $categoryId;
    }
}
