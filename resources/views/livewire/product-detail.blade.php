<div class="bg-gray-100 min-h-screen py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto bg-white rounded-xl shadow p-6 grid md:grid-cols-2 gap-10">

        <!-- Product Image -->
        <div>
            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-[400px] object-cover rounded-xl shadow">
        </div>

        <!-- Product Info -->
        <div class="flex flex-col justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $product->name }}</h1>
                <p class="text-lg text-green-600 font-semibold mb-4">₦{{ number_format($product->price, 2) }}</p>
                <p class="text-gray-700 mb-6">{{ $product->description }}</p>
            </div>

            <div class="flex items-center gap-4">
                <input type="number" min="1" value="1" class="w-20 px-2 py-1 border rounded-lg">
                <button class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition">
                    Add to Cart
                </button>
            </div>
        </div>
    </div>
</div>
