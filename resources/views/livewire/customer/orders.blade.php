<div class="p-6">
    <h2 class="text-2xl font-bold mb-4 text-gray-800">My Orders</h2>

    @forelse ($orders as $order)
        <div class="bg-white shadow rounded-lg p-4 mb-4">
            <div class="flex justify-between">
                <div>
                    <p class="text-gray-600"><strong>Order ID:</strong> {{ $order->id }}</p>
                    <p class="text-gray-600"><strong>Total:</strong> ₦{{ number_format($order->total, 2) }}</p>
                    <p class="text-gray-600"><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
                </div>
                <div class="text-right text-gray-500 text-sm">
                    {{ $order->created_at->format('d M Y') }}
                </div>
            </div>
        </div>
    @empty
        <p class="text-gray-600">You haven't placed any orders yet.</p>
    @endforelse
</div>
