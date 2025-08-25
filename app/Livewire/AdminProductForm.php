<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Category;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;

class AdminProductForm extends Component
{
    use WithFileUploads;

    public $product;
    public $name;
    public $description;
    public $price;
    public $stock;
    public $image;
    public $existingImage;
    public $categories;
    public $category_id;

    public function mount($product = null)
    {
        $this->categories = Category::all(); // Load all categories

        if ($product) {
            $this->product = Product::findOrFail($product);
            $this->name = $this->product->name;
            $this->description = $this->product->description;
            $this->price = $this->product->price;
            $this->stock = $this->product->stock;
            $this->existingImage = $this->product->image;
            $this->category_id = $this->product->category_id;
        }
    }

    public function save()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
        ];

        if (!$this->product) {
            $rules['image'] = 'required|image|max:2048';
        } else {
            $rules['image'] = 'nullable|image|max:2048';
        }

        $this->validate($rules);

        $data = [
            'name' => $this->name,
            'slug' => Str::slug($this->name),
            'description' => $this->description,
            'price' => $this->price,
            'stock' => $this->stock,
            'category_id' => $this->category_id,
        ];

        if ($this->image) {
            $data['image'] = $this->image->store('products', 'public');
        }

        if ($this->product) {
            $this->product->update($data);
            $message = 'Product updated successfully';
        } else {
            Product::create($data);
            $message = 'Product created successfully';
        }

        session()->flash('message', $message);
        return redirect()->route('admin.products.index');
    }

    public function render()
    {
        return view('livewire.admin-product-form');
    }
}
