<div class="flex h-screen overflow-hidden bg-gray-50">
    @auth
    <!-- Reused sidebar from your checkout -->
    <aside class="w-64 bg-white border-r border-gray-200 p-6 fixed top-0 left-0 h-screen z-30">
        <div class="flex items-center mb-8">
            <i class="fas fa-gem text-2xl text-indigo-600 mr-3"></i>
            <h2 class="text-xl font-semibold text-gray-800">Dashboard</h2>
        </div>
        <!-- Include your existing sidebar menu here -->
    </aside>

    <div class="flex-1 ml-64 flex flex-col">
        <!-- Reused header -->
        <header class="bg-white border-b border-gray-200 fixed top-0 left-64 right-0 z-20 px-8 py-4">
            <div class="flex justify-between items-center">
                <div class="text-2xl font-bold text-gray-800">
                    <span class="text-indigo-600">Lexicon</span> Luxury
                </div>
                <!-- Include your existing header content -->
            </div>
        </header>

        <main class="flex-1 overflow-y-auto mt-16 p-8">
            <div class="max-w-4xl mx-auto">
                <!-- Success Message -->
                @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-check-circle text-green-500"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-green-700">
                                {{ session('success') }}
                            </p>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Order Confirmation Content -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-6 sm:p-8">
                        <div class="text-center">
                            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
                                <i class="fas fa-check text-green-600 text-2xl"></i>
                            </div>
                            <h1 class="text-2xl font-bold text-gray-900 mb-2">
                                Order #{{ $order->id }} Confirmed
                            </h1>
                            <p class="text-gray-600 mb-6">
                                Thank you for your purchase! A confirmation has been sent to {{ $order->email }}.
                            </p>
                        </div>

                        <!-- Order Summary -->
                        <div class="mt-8 border-t border-gray-200 pt-8">
                            <h2 class="text-lg font-bold mb-4">Order Summary</h2>
                            <div class="space-y-4">
                                @foreach($order->items as $item)
                                <div class="flex justify-between items-center py-3 border-b border-gray-100">
                                    <div class="flex items-center">
                                        <img src="{{ asset('storage/' . $item->product->image) }}"
                                             class="w-12 h-12 rounded-md object-cover mr-4">
                                        <div>
                                            <h3 class="font-medium">{{ $item->product->name }}</h3>
                                            <p class="text-sm text-gray-500">{{ $item->quantity }} × ₦{{ number_format($item->price, 2) }}</p>
                                        </div>
                                    </div>
                                    <span class="font-medium">₦{{ number_format($item->price * $item->quantity, 2) }}</span>
                                </div>
                                @endforeach
                            </div>

                            <div class="mt-6 space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Subtotal</span>
                                    <span class="font-medium">₦{{ number_format($order->items->sum(function($item) { return $item->price * $item->quantity; }), 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Shipping</span>
                                    <span class="font-medium">₦{{ number_format($order->total - $order->items->sum(function($item) { return $item->price * $item->quantity; }), 2) }}</span>
                                </div>
                                <div class="flex justify-between pt-2 border-t border-gray-200">
                                    <span class="font-bold">Total</span>
                                    <span class="font-bold text-lg">₦{{ number_format($order->total, 2) }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Shipping Information -->
                        <div class="mt-8 grid md:grid-cols-2 gap-8">
                            <div>
                                <h2 class="text-lg font-bold mb-4">Shipping Information</h2>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <p class="font-medium">{{ $order->name }}</p>
                                    <p class="text-gray-600 mt-1">{{ $order->address }}</p>
                                    <p class="text-gray-600 mt-1">Phone: {{ $order->phone }}</p>
                                </div>
                            </div>

                            <div>
                                <h2 class="text-lg font-bold mb-4">Payment Method</h2>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    @if($order->payment_method === 'cod')
                                        <div class="flex items-center">
                                            <i class="fas fa-money-bill-wave text-green-500 mr-3"></i>
                                            <span>Cash on Delivery</span>
                                        </div>
                                    @else
                                        <div class="flex items-center">
                                            <i class="far fa-credit-card text-indigo-500 mr-3"></i>
                                            <span>Test Card Payment</span>
                                        </div>
                                        <p class="text-sm text-yellow-600 mt-2">
                                            <i class="fas fa-info-circle"></i> This was a test transaction
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="mt-8 flex flex-col sm:flex-row justify-center gap-4">
                            <a href="{{ route('customer.orders') }}"
                               class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-center">
                                View Order History
                            </a>
                            <a href="/"
                               class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-center">
                                Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    @endauth
</div>

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@endpush
