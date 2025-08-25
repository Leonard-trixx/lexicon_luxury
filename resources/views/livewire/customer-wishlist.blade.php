<div class="flex-1 overflow-y-auto p-8">
    <div class="max-w-7xl mx-auto">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
            <!-- Header Section -->
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-heart text-red-500 mr-3"></i>My Wishlist
                </h2>
                <div class="text-sm text-gray-500">
                    @if($isLoading)
                        <i class="fas fa-spinner fa-spin mr-1"></i>
                    @endif
                    {{ $wishlistCount }} {{ \Illuminate\Support\Str::plural('item', $wishlistCount) }}
                </div>
            </div>

            <!-- Error State -->
            @if($hasError)
                <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-circle text-red-400"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-red-700">
                                We encountered an error loading your wishlist.
                                <button wire:click="loadWishlist" class="font-medium text-red-600 hover:text-red-500">
                                    Try again
                                </button>
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Loading State -->
            @if($isLoading && $wishlistCount === 0 && !$hasError)
                <div class="text-center py-12">
                    <div class="mx-auto w-24 h-24 flex items-center justify-center mb-4">
                        <i class="fas fa-spinner fa-spin text-3xl text-indigo-600"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-800 mb-2">Loading your wishlist</h3>
                </div>
            @elseif(!$hasError && $wishlistCount > 0)
                <!-- Wishlist Items Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($wishlistProducts as $item)
                        @if($item->product)
                            <div class="bg-white rounded-lg border border-gray-200 overflow-hidden transition-all hover:shadow-md hover:-translate-y-1">
                                <!-- Product Image -->
                                <div class="relative">
                                    <a href="{{ route('product.details', $item->product->slug) }}" class="block">
                                        <img src="{{ $item->product->image ? asset('storage/'.$item->product->image) : asset('images/placeholder-product.png') }}"
                                             alt="{{ $item->product->name }}"
                                             class="w-full h-56 object-cover hover:opacity-90 transition-opacity">
                                    </a>
                                    <!-- Wishlist Button -->
                                    <button wire:click="removeFromWishlist({{ $item->product->id }})"
                                            wire:loading.attr="disabled"
                                            class="absolute top-3 right-3 bg-white/90 p-2 rounded-full shadow-md hover:bg-red-50 transition-colors"
                                            title="Remove from wishlist">
                                        <i class="fas fa-heart text-red-500"></i>
                                        <span wire:loading wire:target="removeFromWishlist({{ $item->product->id }})" class="ml-1">
                                            <i class="fas fa-spinner fa-spin"></i>
                                        </span>
                                    </button>
                                </div>

                                <!-- Product Details -->
                                <div class="p-5">
                                    <a href="{{ route('product.details', $item->product->slug) }}" class="block">
                                        <h3 class="font-medium text-gray-800 mb-1 hover:text-indigo-600 transition-colors">
                                            {{ $item->product->name }}
                                        </h3>
                                    </a>
                                    <p class="text-xs text-gray-400 mb-2">
                                        {{ optional($item->product->category)->name ?? 'Uncategorized' }}
                                    </p>
                                    <p class="text-sm text-gray-500 mb-4 line-clamp-2">
                                        {{ $item->product->description }}
                                    </p>
                                    <div class="flex justify-between items-center">
                                        <span class="font-bold text-indigo-600">₦{{ number_format($item->product->price, 2) }}</span>
                                        <button wire:click="addToCart({{ $item->product->id }})"
                                                wire:loading.attr="disabled"
                                                class="text-white bg-indigo-600 hover:bg-indigo-700 p-2 rounded-full transition-colors flex items-center justify-center"
                                                title="Add to cart">
                                            <i class="fas fa-shopping-cart"></i>
                                            <span wire:loading wire:target="addToCart({{ $item->product->id }})" class="ml-1">
                                                <i class="fas fa-spinner fa-spin"></i>
                                            </span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @elseif(!$hasError)
                <!-- Empty State -->
                <div class="text-center py-12">
                    <div class="mx-auto w-24 h-24 bg-red-50 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-heart text-red-400 text-3xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-800 mb-2">Your wishlist is empty</h3>
                    <p class="text-gray-500 mb-6">Save items you love for later by clicking the heart icon</p>
                    <a href="{{ route('Home') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i> Continue Shopping
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
