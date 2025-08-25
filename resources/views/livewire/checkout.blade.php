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
                <a href="{{ route('customer.cart') }}" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-indigo-50 transition-colors {{ request()->is('customer/cart') ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-gray-700' }}">
                    <i class="fas fa-shopping-cart text-indigo-500 mr-3"></i>
                    My Cart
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
                            {{ $cartItemsCount }}
                        </span>
                    </a>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto mt-16 p-8">
            <div class="max-w-4xl mx-auto">
                <h1 class="text-2xl font-bold mb-6 flex items-center gap-2">
                    <i class="fas fa-credit-card text-indigo-600"></i>
                    Checkout
                </h1>

                <div class="grid md:grid-cols-2 gap-8">
                    <!-- Order Summary -->
                    <div class="bg-white rounded-xl border border-gray-200 p-6">
                        <h2 class="text-lg font-bold mb-4 flex items-center gap-2">
                            <i class="fas fa-receipt text-indigo-600"></i>
                            Order Summary
                        </h2>

                        <div class="divide-y divide-gray-200">
                            @foreach($cartItems as $item)
                            <div class="py-4 flex justify-between">
                                <div class="flex items-center gap-3">
                                    <img src="{{ asset('storage/' . $item['image']) }}"
                                         class="w-16 h-16 object-cover rounded border border-gray-200">
                                    <div>
                                        <h3 class="font-medium">{{ $item['name'] }}</h3>
                                        <p class="text-sm text-gray-500">{{ $item['quantity'] }} × ₦{{ number_format($item['price'], 2) }}</p>
                                    </div>
                                </div>
                                <p class="font-semibold">₦{{ number_format($item['price'] * $item['quantity'], 2) }}</p>
                            </div>
                            @endforeach
                        </div>

                        <div class="border-t border-gray-200 pt-4 mt-4">
                            <div class="flex justify-between mb-2">
                                <span>Subtotal:</span>
                                <span>₦{{ number_format($subtotal, 2) }}</span>
                            </div>
                            <div class="flex justify-between mb-2">
                                <span>Shipping:</span>
                                <span>₦{{ number_format($shippingFee, 2) }}</span>
                            </div>
                            <div class="flex justify-between font-bold text-lg pt-2 border-t border-gray-200">
                                <span>Total:</span>
                                <span>₦{{ number_format($total, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="bg-white rounded-xl border border-gray-200 p-6">
                        <h2 class="text-lg font-bold mb-4 flex items-center gap-2">
                            <i class="fas fa-wallet text-indigo-600"></i>
                            Payment Method
                        </h2>

                        @if($step === 1)
                        <div class="space-y-4 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                                <input type="text" wire:model.lazy="name" name="name"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                <input type="email" wire:model.lazy="email" name="email"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                                @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                                <input type="tel" wire:model.lazy="phone" name="phone"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                                @error('phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Shipping Address</label>
                                <textarea wire:model.lazy="address" name="address"
                                          class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                                @error('address') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        @endif

                        @if($step === 2)
                        <div class="space-y-4 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Payment Option</label>
                                <div class="space-y-2">
                                    <label class="flex items-center gap-3 p-3 border rounded-lg cursor-pointer hover:border-indigo-400">
                                        <input type="radio" wire:model.lazy="paymentMethod" name="paymentMethod" value="test_card" class="text-indigo-600" checked>
                                        <i class="far fa-credit-card text-purple-500"></i>
                                        <span>Test Card Payment</span>
                                    </label>
                                    <label class="flex items-center gap-3 p-3 border rounded-lg cursor-pointer hover:border-indigo-400">
                                        <input type="radio" wire:model.lazy="paymentMethod" name="paymentMethod" value="cod" class="text-indigo-600">
                                        <i class="fas fa-money-bill-wave text-green-500"></i>
                                        <span>Cash on Delivery</span>
                                    </label>
                                </div>
                                @error('paymentMethod') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            @if($paymentMethod === 'test_card')
                            <div class="p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                                <div class="flex items-start">
                                    <i class="fas fa-info-circle text-yellow-500 mt-1 mr-2"></i>
                                    <div>
                                        <p class="font-medium text-yellow-800">TEST MODE ACTIVATED</p>
                                        <p class="text-sm text-yellow-700">No real payment will be processed. Click "Complete Checkout" to simulate payment.</p>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                        @endif

                        <div class="flex justify-between pt-4 border-t border-gray-200">
                            @if($step > 1)
                            <button type="button" wire:click="prevStep"
                                    class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                                Back
                            </button>
                            @endif

                            @if($step < 2)
                            <button type="button" wire:click="nextStep"
                                    class="ml-auto px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                                Continue
                            </button>
                            @else
                            <button type="button" wire:click="confirmPayment"
                                    wire:loading.attr="disabled"
                                    class="ml-auto px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 flex items-center gap-2">
                                <span wire:loading.remove>Complete Secure Checkout</span>
                                <span wire:loading>
                                    <i class="fas fa-spinner fa-spin"></i> Processing...
                                </span>
                            </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Payment Confirmation Modal -->
    @if($showPaymentConfirmation)
    <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-indigo-100 sm:mx-0 sm:h-10 sm:w-10">
                            <i class="fas fa-credit-card text-indigo-600"></i>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                Confirm Payment
                            </h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500">
                                    Are you sure you want to proceed with this payment of ₦{{ number_format($total, 2) }}?
                                </p>
                                @if($paymentMethod === 'test_card')
                                <p class="text-xs text-yellow-600 mt-2">
                                    <i class="fas fa-exclamation-circle"></i> This is a test payment - no real transaction will occur
                                </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button wire:click="processPayment" type="button"
                            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                        <span wire:loading.remove>Confirm Payment</span>
                        <span wire:loading>
                            <i class="fas fa-spinner fa-spin"></i> Processing...
                        </span>
                    </button>
                    <button wire:click="$set('showPaymentConfirmation', false)" type="button"
                            class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
    @endauth
</div>

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@endpush
