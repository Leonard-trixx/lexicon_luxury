<div class="p-8">
    <!-- Header (matches home.blade.php product section style) -->
    <div class="flex justify-between items-center mb-8">
        <h2 class="text-2xl font-semibold text-gray-800 flex items-center">
            <i class="fas fa-shopping-bag text-indigo-600 mr-3"></i>My Orders
        </h2>
    </div>

    @if($orders->count())
        <!-- Order Cards (matches product card styling) -->
        <div class="grid grid-cols-1 gap-6">
            @foreach($orders as $order)
                <div class="bg-white rounded-lg border border-gray-200 overflow-hidden transition-transform hover:shadow-md hover:-translate-y-1">
                    <div class="p-5">
                        <div class="flex justify-between items-start mb-3">
                            <h3 class="font-medium text-gray-800">
                                <i class="fas fa-receipt text-indigo-500 mr-2"></i>Order #{{ $order->order_number }}
                            </h3>
                            <span class="px-3 py-1 rounded-full text-xs font-medium
                                {{ $order->status == 'completed' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $order->status == 'processing' ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $order->status == 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                            <div>
                                <p class="text-gray-500">Date</p>
                                <p>{{ $order->created_at->format('M d, Y') }}</p>
                            </div>
                            <div>
                                <p class="text-gray-500">Items</p>
                                <p>{{ $order->items_count }} products</p>
                            </div>
                            <div>
                                <p class="text-gray-500">Total</p>
                                <p class="font-bold text-indigo-600">₦{{ number_format($order->total, 2) }}</p>
                            </div>
                        </div>

                        <div class="mt-4 flex justify-end">
                            <a href="{{ route('customer.orders', $order) }}"
                               class="text-indigo-600 hover:text-indigo-800 text-sm font-medium flex items-center">
                                View Details <i class="fas fa-chevron-right ml-1 text-xs"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <!-- Empty State (matches home.blade.php empty products) -->
        <div class="text-center py-12">
            <i class="fas fa-shopping-bag text-4xl text-gray-300 mb-4"></i>
            <p class="text-gray-500">You have no orders yet</p>
            <a href="{{ route('Home') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                <i class="fas fa-store mr-2"></i> Start Shopping
            </a>
        </div>
    @endif
</div>
