<?php

namespace App\Livewire;

use App\Models\Order;
use Livewire\Component;
use Livewire\WithPagination;

class AdminOrderList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind'; // matches your styling

    public function markAsShipped($id)
    {
        $order = Order::findOrFail($id);
        $order->status = 'shipped';
        $order->save();

        session()->flash('message', 'Order marked as shipped.');
    }

    public function render()
    {
        return view('livewire.admin-order-list', [
            'orders' => Order::with('user')
                ->latest()
                ->paginate(10)
        ]);
    }
}
