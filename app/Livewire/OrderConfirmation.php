<?php

namespace App\Livewire;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class OrderConfirmation extends Component
{
    public Order $order;
    public $orderItems;

    public function mount(Order $order)
    {
        // Verify order belongs to authenticated user
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $this->order = $order->load(['items.product']);
        $this->orderItems = $order->items;
    }

    public function render()
    {
        return view('livewire.order-confirmation');
    }
}
