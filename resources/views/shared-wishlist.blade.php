@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-gray-800">
                <i class="fas fa-heart text-red-500 mr-2"></i>
                {{ $user->name }}'s Wishlist
            </h1>
            <p class="text-gray-500 mt-2">
                {{ $wishlistItems->count() }} {{ Str::plural('item', $wishlistItems->count()) }}
            </p>
        </div>

        @if($wishlistItems->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($wishlistItems as $item)
                    <div class="border rounded-lg overflow-hidden hover:shadow-md transition-shadow">
                        <div class="relative">
                            <img src="{{ $item->product->image ? asset('storage/'.$item->product->image) : asset('images/placeholder-product.png') }}"
                                 alt="{{ $item->product->name }}"
                                 class="w-full h-48 object-cover">
                        </div>
                        <div class="p-4">
                            <h3 class="font-medium text-gray-800">{{ $item->product->name }}</h3>
                            <p class="text-sm text-gray-500 mt-1">
                                {{ optional($item->product->category)->name ?? 'Uncategorized' }}
                            </p>
                            <p class="text-indigo-600 font-bold mt-2">
                                ₦{{ number_format($item->product->price, 2) }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-heart text-gray-400 text-3xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-800">This wishlist is empty</h3>
            </div>
        @endif
    </div>
</div>
@endsection
