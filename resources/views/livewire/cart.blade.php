<div class="flex h-screen overflow-hidden bg-gray-50">
    @auth
    <aside class="w-64 bg-white border-r border-gray-200 p-6 fixed top-0 left-0 h-screen z-30">
        <div class="flex items-center mb-8">
            <i class="fas fa-gem text-2xl text-indigo-600 mr-3"></i>
            <h2 class="text-xl font-semibold text-gray-800">Dashboard</h2>
        </div>

        <ul class="space-y-1">
            @role('customer')
            <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-2 mt-6">My Account</h3>
            <li>
                <a href="{{ route('customer.orders') }}" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-indigo-50 transition-colors {{ request()->is('customer/orders*') ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-gray-700' }}">
                    <i class="fas fa-shopping-bag text-indigo-500 mr-3"></i>
                    My Orders
                </a>
            </li>
            <li>
                <a href="{{ route('customer.profile') }}" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-indigo-50 transition-colors {{ request()->is('customer/profile') ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-gray-700' }}">
                    <i class="fas fa-user-circle text-indigo-500 mr-3"></i>
                    Profile
                </a>
            </li>
            <li>
                <a href="{{ route('customer.cart') }}" class="flex items-center px-4 py-2.5 rounded-lg bg-indigo-50 text-indigo-700 font-medium">
                    <i class="fas fa-shopping-cart text-indigo-500 mr-3"></i>
                    My Cart <span class="ml-auto bg-indigo-600 text-white text-xs px-2 py-0.5 rounded-full">{{ count($cartItems) }}</span>
                </a>
            </li>
            @endrole

            <li class="border-t border-gray-200 mt-4 pt-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center w-full px-4 py-2.5 rounded-lg hover:bg-red-50 transition-colors text-gray-700 hover:text-red-600">
                        <i class="fas fa-sign-out-alt text-red-500 mr-3"></i>
                        Logout
                    </button>
                </form>
            </li>
        </ul>
    </aside>

    <div class="flex-1 ml-64 flex flex-col">
        <header class="bg-white border-b border-gray-200 fixed top-0 left-64 right-0 z-20 px-8 py-4">
            <div class="flex justify-between items-center">
                <div class="text-2xl font-bold text-gray-800">
                    <span class="text-indigo-600">Lexicon</span> Luxury
                </div>
                <div class="flex items-center space-x-6">
                    <div class="flex items-center space-x-2 bg-indigo-50 px-4 py-2 rounded-full">
                        <i class="fas fa-user-circle text-indigo-600"></i>
                        <span class="text-sm font-medium text-indigo-700">{{ Auth::user()->name }}</span>
                    </div>

                    <a href="{{ route('customer.cart') }}" class="relative text-gray-600 hover:text-indigo-600">
                        <i class="fas fa-shopping-cart text-xl"></i>
                        <span class="absolute -top-2 -right-2 bg-indigo-600 text-white text-xs font-bold px-1.5 py-0.5 rounded-full">
                            {{ count($cartItems) }}
                        </span>
                    </a>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto mt-16 p-8">
            <div class="max-w-5xl mx-auto bg-white p-8 rounded-xl shadow-sm border border-gray-200">
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                        <i class="fas fa-shopping-cart text-indigo-600 mr-3"></i>
                        Your Shopping Cart
                    </h2>
                    <span class="text-sm text-gray-500">{{ count($cartItems) }} item(s)</span>
                </div>

                @if(count($cartItems) > 0)
                    <div class="divide-y divide-gray-200">
                        @foreach ($cartItems as $item)
                            <div class="py-6 flex flex-col md:flex-row gap-6">
                                <div class="flex-shrink-0">
                                    <img src="{{ asset('storage/' . $item['image']) }}"
                                         class="w-32 h-32 object-cover rounded-lg border border-gray-200"
                                         alt="{{ $item['name'] }}">
                                </div>

                                <div class="flex-1 flex flex-col md:flex-row md:items-center gap-6">
                                    <div class="flex-1">
                                        <h4 class="text-lg font-semibold text-gray-800">{{ $item['name'] }}</h4>
                                        <p class="text-indigo-600 font-medium mt-1">₦{{ number_format($item['price'], 2) }}</p>
                                    </div>

                                    <div class="flex items-center gap-3">
                                        <button wire:click="decreaseQty({{ $item['id'] }})"
                                                class="w-10 h-10 flex items-center justify-center bg-gray-100 hover:bg-gray-200 rounded-full transition-colors">
                                            <i class="fas fa-minus text-gray-600"></i>
                                        </button>
                                        <span class="w-12 text-center text-lg font-medium">{{ $item['quantity'] }}</span>
                                        <button wire:click="increaseQty({{ $item['id'] }})"
                                                class="w-10 h-10 flex items-center justify-center bg-gray-100 hover:bg-gray-200 rounded-full transition-colors">
                                            <i class="fas fa-plus text-gray-600"></i>
                                        </button>
                                    </div>

                                    <div class="text-right">
                                        <p class="text-lg font-bold text-gray-800">₦{{ number_format($item['price'] * $item['quantity'], 2) }}</p>
                                        <button wire:click="removeItem({{ $item['id'] }})"
                                                class="text-red-500 hover:text-red-700 text-sm flex items-center justify-end gap-1 mt-1 transition-colors">
                                            <i class="fas fa-trash-alt text-xs"></i>
                                            Remove
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-8 pt-6 border-t border-gray-200">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-500">Subtotal</p>
                                <p class="text-xl font-bold text-gray-800">
                                    ₦{{ number_format(collect($cartItems)->sum(fn($item) => $item['price'] * $item['quantity']), 2) }}
                                </p>
                            </div>
                            <a href="/checkout"
                               class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg font-medium flex items-center gap-2 transition-colors">
                                <i class="fas fa-credit-card"></i>
                                Proceed to Checkout
                            </a>
                        </div>
                    </div>
                @else
                    <div class="text-center py-12">
                        <i class="fas fa-shopping-cart text-4xl text-gray-300 mb-4"></i>
                        <h3 class="text-xl font-medium text-gray-500 mb-2">Your cart is empty</h3>
                        <p class="text-gray-400 mb-6">Start shopping to add items to your cart</p>
                        <a href="{{ route('Home') }}"
                           class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-colors">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Continue Shopping
                        </a>
                    </div>
                @endif
            </div>
        </main>
    </div>
    @endauth
</div>

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@endpush

@push('scripts')
<script>
    document.addEventListener('livewire:load', function () {
        Livewire.on('cartUpdated', (message) => {
            Toastify({
                text: message || 'Cart updated successfully',
                duration: 3000,
                close: true,
                gravity: "top",
                position: "right",
                backgroundColor: "#4f46e5",
            }).showToast();
        });

        Livewire.on('cartError', (message) => {
            Toastify({
                text: message || 'An error occurred',
                duration: 3000,
                close: true,
                gravity: "top",
                position: "right",
                backgroundColor: "#ef4444",
            }).showToast();
        });
    });
</script>
@endpush
