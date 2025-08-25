<div class="p-6">
    <h2 class="text-2xl font-bold mb-6 flex items-center">
        <i class="fas fa-tachometer-alt text-indigo-600 mr-3"></i>Admin Dashboard
    </h2>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <!-- Total Products -->
        <div class="bg-white shadow-md rounded-xl p-5 border border-gray-200">
            <div class="flex items-center">
                <div class="bg-indigo-100 p-3 rounded-full mr-4">
                    <i class="fas fa-box text-indigo-600"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Total Products</p>
                    <p class="text-2xl font-bold">{{ $stats['products'] }}</p>
                </div>
            </div>
        </div>

        <!-- Total Orders -->
        <div class="bg-white shadow-md rounded-xl p-5 border border-gray-200">
            <div class="flex items-center">
                <div class="bg-green-100 p-3 rounded-full mr-4">
                    <i class="fas fa-shopping-cart text-green-600"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Total Orders</p>
                    <p class="text-2xl font-bold">{{ $stats['orders'] }}</p>
                </div>
            </div>
        </div>

        <!-- Pending Orders -->
        <div class="bg-white shadow-md rounded-xl p-5 border border-gray-200">
            <div class="flex items-center">
                <div class="bg-yellow-100 p-3 rounded-full mr-4">
                    <i class="fas fa-clock text-yellow-600"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Pending Orders</p>
                    <p class="text-2xl font-bold">{{ $stats['pending_orders'] }}</p>
                </div>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="bg-white shadow-md rounded-xl p-5 border border-gray-200">
            <div class="flex items-center">
                <div class="bg-purple-100 p-3 rounded-full mr-4">
                    <i class="fas fa-dollar-sign text-purple-600"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Total Revenue</p>
                    <p class="text-2xl font-bold">${{ number_format($stats['revenue'], 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Manage Products -->
        <div class="bg-white shadow-md rounded-xl p-5 border border-gray-200">
            <h3 class="text-xl font-semibold mb-2 flex items-center">
                <i class="fas fa-box text-indigo-600 mr-2"></i>Products
            </h3>
            <p class="text-sm text-gray-600 mb-4">Add, edit, or delete products.</p>
            <div class="flex space-x-2">
                <a href="{{ route('admin.products.index') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm">
                    Manage Products
                </a>
                <a href="{{ route('admin.products.create') }}" class="border border-indigo-600 text-indigo-600 hover:bg-indigo-50 px-4 py-2 rounded-lg text-sm">
                    <i class="fas fa-plus mr-1"></i> Add New
                </a>
            </div>
        </div>

        <!-- Manage Orders -->
        <div class="bg-white shadow-md rounded-xl p-5 border border-gray-200">
            <h3 class="text-xl font-semibold mb-2 flex items-center">
                <i class="fas fa-shopping-cart text-green-600 mr-2"></i>Orders
            </h3>
            <p class="text-sm text-gray-600 mb-4">View and update order statuses.</p>
            <a href="{{ route('admin.orders') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm">
                Manage Orders
            </a>
        </div>

        <!-- Manage Users -->
        <div class="bg-white shadow-md rounded-xl p-5 border border-gray-200">
            <h3 class="text-xl font-semibold mb-2 flex items-center">
                <i class="fas fa-users text-purple-600 mr-2"></i>Users
            </h3>
            <p class="text-sm text-gray-600 mb-4">View customers and manage roles.</p>
            <a href="{{ route('admin.users') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm">
                Manage Users
            </a>
        </div>
    </div>

    <!-- Recent Orders Table -->
    <div class="bg-white shadow-md rounded-xl p-5 border border-gray-200 mb-8">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold flex items-center">
                <i class="fas fa-history text-blue-600 mr-2"></i>Recent Orders
            </h3>
            <a href="{{ route('admin.orders') }}" class="text-sm text-blue-600 hover:underline">View All</a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order #</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Items</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($recent_orders as $order)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            #{{ $order->id }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $order->user->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">
                                @foreach($order->items as $item)
                                <div>{{ $item->quantity }} × {{ $item->product->name }}</div>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            ${{ number_format($order->total_amount, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs rounded-full
                                {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' :
                                   ($order->status === 'processing' ? 'bg-blue-100 text-blue-800' :
                                   ($order->status === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800')) }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $order->created_at->format('M d, Y') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Popular Product -->
    @if($stats['popular_product'])
    <div class="bg-white shadow-md rounded-xl p-5 border border-gray-200">
        <h3 class="text-lg font-semibold mb-4 flex items-center">
            <i class="fas fa-star text-yellow-500 mr-2"></i>Popular Product
        </h3>
        <div class="flex items-center">
            <div class="w-16 h-16 bg-gray-100 rounded-lg mr-4 overflow-hidden">
                @if($stats['popular_product']->image)
                <img src="{{ asset('storage/'.$stats['popular_product']->image) }}" class="w-full h-full object-cover">
                @else
                <div class="w-full h-full flex items-center justify-center text-gray-400">
                    <i class="fas fa-box text-2xl"></i>
                </div>
                @endif
            </div>
            <div>
                <h4 class="font-medium">{{ $stats['popular_product']->name }}</h4>
                <p class="text-sm text-gray-600">{{ $stats['popular_product']->orders_count }} orders</p>
                <p class="text-sm font-semibold text-indigo-600">${{ number_format($stats['popular_product']->price, 2) }}</p>
            </div>
        </div>
    </div>
    @endif
</div>

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endpush
