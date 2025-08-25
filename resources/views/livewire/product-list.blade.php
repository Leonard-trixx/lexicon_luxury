<div class="bg-gray-100 min-h-screen p-4 sm:p-8">
    <div class="max-w-7xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-8 text-center">All Products</h1>

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- SIDEBAR: CATEGORIES -->
            <aside class="w-full lg:w-1/4 bg-white rounded-xl shadow p-4">
                <h2 class="text-lg font-semibold text-gray-700 mb-4">Categories</h2>
                <ul class="space-y-2">
                    <li>
                        <button wire:click="filterBy('all')" class="w-full text-left px-3 py-2 rounded hover:bg-blue-100 {{ $selectedCategory === 'all' ? 'bg-blue-50 font-semibold text-blue-600' : 'text-gray-700' }}">
                            All Products
                        </button>
                    </li>
                    @foreach ($categories as $category)
                        <li>
                            <button wire:click="filterBy('{{ $category->id }}')" class="w-full text-left px-3 py-2 rounded hover:bg-blue-100 {{ $selectedCategory == $category->id ? 'bg-blue-50 font-semibold text-blue-600' : 'text-gray-700' }}">
                                {{ $category->name }}
                            </button>
                        </li>
                    @endforeach
                </ul>
            </aside>

            <!-- PRODUCT GRID -->
            <section class="w-full lg:w-3/4">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    @forelse ($products as $product)
                        <div class="bg-white rounded-xl shadow hover:shadow-lg transition">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-48 object-cover rounded-t-xl">

                            <div class="p-4">
                                <h3 class="font-semibold text-lg text-gray-800 truncate">{{ $product->name }}</h3>
                                <p class="text-sm text-gray-500 mb-3">{{ Str::limit($product->description, 60) }}</p>
                                <div class="flex items-center justify-between">
                                    <span class="text-green-600 font-bold">₦{{ number_format($product->price, 2) }}</span>
                                    <button class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700 text-sm">Add to Cart</button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-600 col-span-full text-center">No products available.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</div>
