<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;

class AdminProductList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public function deleteProduct($id)
    {
        Product::findOrFail($id)->delete();

        $this->emit('show-notification', 'Product deleted successfully');
    }

    public function render()
    {
        return view('livewire.admin-product-list', [
            'products' => Product::latest()->paginate(10)
        ]);
    }
}
