<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Checkout extends Component
{
    public $step = 1;
    public $cartItems = [];
    public $subtotal = 0;
    public $shippingFee = 500;
    public $total = 0;
    public $cartItemsCount = 0;
    public $paymentMethod = 'test_card';
    public $isProcessing = false;
    public $showPaymentConfirmation = false;

    // Shipping Info
    public $name = '';
    public $email = '';
    public $phone = '';
    public $address = '';

    protected $rules = [
        'name' => 'required|string|min:3|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'required|string|min:10|max:20',
        'address' => 'required|string|min:10|max:500',
        'paymentMethod' => 'required|in:test_card,cod',
    ];

    protected $messages = [
        'phone.min' => 'Phone number must be at least 10 digits',
        'address.min' => 'Address must be at least 10 characters',
    ];

    public function mount()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
        $this->loadCartData();
    }

    public function loadCartData()
    {
        $this->cartItems = Auth::user()->cartItems()
            ->with('product')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->product_id,
                    'name' => $item->product->name,
                    'price' => $item->product->price,
                    'image' => $item->product->image,
                    'quantity' => $item->quantity,
                ];
            })->toArray();

        $this->cartItemsCount = count($this->cartItems);
        $this->calculateTotals();
    }

    public function calculateTotals()
    {
        $this->subtotal = collect($this->cartItems)->sum(fn($item) => $item['price'] * $item['quantity']);
        $this->total = $this->subtotal + $this->shippingFee;
    }

    public function nextStep()
    {
        if ($this->step === 1) {
            $this->validate([
                'name' => $this->rules['name'],
                'email' => $this->rules['email'],
                'phone' => $this->rules['phone'],
                'address' => $this->rules['address']
            ]);
        }
        $this->step++;
    }

    public function prevStep()
    {
        $this->step--;
    }

    public function confirmPayment()
    {
        $this->validate([
            'paymentMethod' => $this->rules['paymentMethod']
        ]);
        $this->showPaymentConfirmation = true;
    }

    public function processPayment()
    {
        $this->validate();
        $this->isProcessing = true;

        try {
            if (empty($this->cartItems)) {
                throw new \Exception('Your cart is empty');
            }

            $order = $this->createOrder();

            return redirect()
                ->route('order.confirmation', $order)
                ->with('success', $this->getSuccessMessage());

        } catch (\Exception $e) {
            $this->isProcessing = false;
            $this->showPaymentConfirmation = false;
            $this->addError('payment', $e->getMessage());
            return;
        }
    }

    protected function getSuccessMessage()
    {
        return $this->paymentMethod === 'cod'
            ? 'Order placed successfully! You will pay when your items arrive.'
            : 'Payment processed successfully! (TEST MODE)';
    }

    protected function createOrder()
    {
        $order = Order::create([
            'user_id' => Auth::id(),
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'payment_method' => $this->paymentMethod,
            'subtotal' => $this->subtotal,
            'shipping_fee' => $this->shippingFee,
            'total' => $this->total,
            'status' => $this->paymentMethod === 'cod' ? 'pending' : 'completed',
        ]);

        foreach ($this->cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
        }

        Auth::user()->cartItems()->delete();
        $this->cartItemsCount = 0;

        return $order;
    }

    public function render()
    {
        return view('livewire.checkout');
    }
}
