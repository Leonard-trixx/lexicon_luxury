<div
    x-data="{ show: false, message: '' }"
    x-init="
        Livewire.on('show-notification', message => {
            message = message;
            show = true;
            setTimeout(() => show = false, 3000);
        })
    "
    class="p-6 bg-white rounded-lg shadow-sm border border-gray-200 max-w-7xl mx-auto"
>
    <!-- Notification -->
    <div
        x-show="show"
        x-transition
        class="fixed top-4 right-4 p-4 bg-green-100 text-green-700 rounded-lg shadow-lg z-50"
    >
        <span x-text="message"></span>
    </div>

    <!-- Header with Create Button -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800 flex items-center">
            <i class="fas fa-boxes text-indigo-600 mr-3"></i>Manage Products
        </h2>
        <a href="{{ route('admin.products.create') }}"
            class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg flex items-center text-sm font-medium"
        >
            <i class="fas fa-plus mr-2"></i>Add Product
        </a>
    </div>

    <!-- Products Table -->
    <div class="overflow-x-auto border border-gray-200 rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Image</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stock</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($products as $product)
                <tr wire:key="product-{{ $product->id }}">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ ($products->currentPage() - 1) * $products->perPage() + $loop->iteration }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($product->image)
                            <img src="{{ asset('storage/'.$product->image) }}" class="h-10 w-10 rounded object-cover" alt="{{ $product->name }}">
                        @else
                            <div class="h-10 w-10 rounded bg-gray-200 flex items-center justify-center">
                                <i class="fas fa-image text-gray-400"></i>
                            </div>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        {{ $product->name }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        ₦{{ number_format($product->price, 2) }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $product->stock }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex space-x-3">
                            <a href="{{ route('admin.products.edit', $product->id) }}"
                                class="text-indigo-600 hover:text-indigo-900 transition-colors duration-200"
                                title="Edit"
                            >
                                <i class="fas fa-edit"></i>
                            </a>
                            <button wire:click="deleteProduct({{ $product->id }})"
                                    wire:loading.attr="disabled"
                                    class="text-red-600 hover:text-red-900 transition-colors duration-200"
                                    title="Delete"
                            >
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $products->links() }}
    </div>
</div>
