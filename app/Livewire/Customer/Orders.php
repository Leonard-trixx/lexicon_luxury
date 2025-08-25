<?php

namespace App\Livewire\Customer;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Orders extends Component
{
    public $orders;

    public function mount()
    {
        $this->orders = Auth::user()->orders()->latest()->get(); // assuming user has orders relationship
    }

    public function render()
    {
        return view('livewire.customer.orders');
    }
}
