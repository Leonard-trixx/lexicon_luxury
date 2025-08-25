<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CustomerOrders extends Component
{
    public $orders;

    public function mount()
    {
        // Example: Assuming you have an Order model related to the user
        $this->orders = Auth::user()->orders()->latest()->get();
    }

    public function render()
    {
        return view('livewire.customer-orders');
    }
}
