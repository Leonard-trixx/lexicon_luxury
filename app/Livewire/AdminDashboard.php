<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminDashboard extends Component
{
    public $stats = [];

    public function mount()
    {
        $this->stats = [
            'products' => Product::count(),
            'orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'processing_orders' => Order::where('status', 'processing')->count(),
            'completed_orders' => Order::where('status', 'completed')->count(),
            'users' => User::count(),
            'revenue' => Order::sum('total_amount'),
            'popular_product' => Product::select('products.*')
                ->withCount(['orders'])
                ->join('order_items', 'products.id', '=', 'order_items.product_id')
                ->groupBy('products.id')
                ->orderByDesc('orders_count')
                ->first()
        ];
    }

    public function render()
    {
        return view('livewire.admin-dashboard', [
            'recent_orders' => Order::with(['user', 'items.product'])
                                ->latest()
                                ->take(5)
                                ->get()
        ]);
    }
}
