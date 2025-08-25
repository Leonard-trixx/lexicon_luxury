<div class="flex h-screen overflow-hidden bg-gray-50">
    {{-- Guest View (for non-logged in users) --}}
    @guest
    <aside class="w-64 bg-white border-r border-gray-200 p-6 fixed top-0 left-0 h-screen z-30">
        {{-- Sidebar content for guests --}}
        <div class="flex items-center mb-8">
            <i class="fas fa-gem text-2xl text-indigo-600 mr-3"></i>
            <h2 class="text-xl font-semibold text-gray-800">Lexicon Luxury</h2>
        </div>

        <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-4 flex items-center">
            <i class="fas fa-layer-group text-gray-400 mr-2"></i>Categories
        </h3>
        <ul class="space-y-2">
            <li>
                <button wire:click="filterByCategory(null)"
                    class="w-full text-left px-4 py-2.5 rounded-lg hover:bg-indigo-50 transition-colors flex items-center {{ is_null($selectedCategory) ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-gray-700' }}">
                    <i class="fas fa-boxes text-indigo-500 mr-3"></i>
                    All Products
                </button>
            </li>
            @foreach ($categories as $category)
                <li>
                    <button wire:click="filterByCategory('{{ $category->id }}')"
                        class="w-full text-left px-4 py-2.5 rounded-lg hover:bg-indigo-50 transition-colors flex items-center {{ $selectedCategory == $category->id ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-gray-700' }}">
                        <i class="fas fa-tag text-emerald-500 mr-3"></i>
                        {{ $category->name }}
                    </button>
                </li>
            @endforeach
        </ul>
    </aside>

    <div class="flex-1 ml-64 flex flex-col">
        <header class="bg-white border-b border-gray-200 fixed top-0 left-64 right-0 z-20 px-8 py-4">
            <div class="flex justify-between items-center">
                <div class="text-2xl font-bold text-gray-800">
                    <span class="text-indigo-600">Lexicon</span> Luxury
                </div>
                <div class="flex items-center space-x-6">
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" placeholder="Search products..." wire:model.debounce.300ms="search"
                            class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 w-64 text-sm">
                    </div>
                    <a href="/login" class="text-gray-600 hover:text-indigo-600 flex items-center text-sm font-medium">
                        <i class="fas fa-sign-in-alt mr-2"></i>Sign In
                    </a>
                    <a href="/register" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg flex items-center text-sm font-medium transition-colors">
                        <i class="fas fa-user-plus mr-2"></i>Register
                    </a>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto mt-16 p-8">
            {{-- Hero Banner --}}
            <div class="relative mb-10 rounded-xl overflow-hidden h-96 bg-cover bg-center" style="background-image: url('{{ asset('images/hero-banner.jpg') }}')">
                <div class="absolute inset-0 bg-gradient-to-r from-indigo-900/70 to-indigo-700/70"></div>
                <div class="absolute inset-0 flex items-center justify-center text-center px-8">
                    <div class="max-w-2xl">
                        <h1 class="text-4xl font-bold text-white mb-4">
                            <i class="fas fa-crown text-amber-300 mr-3"></i>Premium Technology
                        </h1>
                        <p class="text-xl text-indigo-100 mb-8">
                            Experience luxury redefined with our curated collection
                        </p>
                        <div class="flex justify-center space-x-4">
                            <a href="#products-section" class="bg-white text-indigo-700 px-6 py-3 rounded-lg font-medium flex items-center hover:bg-gray-50 transition-colors">
                                <i class="fas fa-shopping-bag mr-2"></i>Shop Now
                            </a>
                            <a href="#products-section" class="border-2 border-white text-white px-6 py-3 rounded-lg font-medium flex items-center hover:bg-white/10 transition-colors">
                                <i class="fas fa-eye mr-2"></i>View Collections
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Products Section --}}
            <div id="products-section" class="mb-12">
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-2xl font-semibold text-gray-800 flex items-center">
                        <i class="fas fa-box-open text-indigo-600 mr-3"></i>Featured Products
                    </h2>
                    <a href="#products-section" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium flex items-center">
                        View All <i class="fas fa-chevron-right ml-1 text-xs"></i>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @forelse ($products as $product)
                    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden transition-transform hover:shadow-md hover:-translate-y-1">
                        <div class="relative">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                class="w-full h-56 object-cover">
                            <button wire:click="toggleWishlist({{ $product->id }})"
                                    wire:loading.attr="disabled"
                                    class="absolute top-3 right-3 bg-white/90 p-2 rounded-full shadow-md hover:bg-red-50 transition-colors">
                                <i class="{{ $product->isInWishlist ? 'fas' : 'far' }} fa-heart {{ $product->isInWishlist ? 'text-red-500' : 'text-gray-400' }} hover:text-red-500"></i>
                                <span wire:loading wire:target="toggleWishlist({{ $product->id }})" class="ml-1">
                                    <i class="fas fa-spinner fa-spin"></i>
                                </span>
                            </button>
                        </div>
                        <div class="p-5">
                            <h3 class="font-medium text-gray-800 mb-1">{{ $product->name }}</h3>
                            <p class="text-sm text-gray-500 mb-4">{{ Str::limit($product->description, 50) }}</p>
                            <div class="flex justify-between items-center">
                                <span class="font-bold text-indigo-600">₦{{ number_format($product->price, 2) }}</span>
                                <button wire:click="addToCart({{ $product->id }})"
                                        wire:loading.attr="disabled"
                                        class="text-white bg-indigo-600 hover:bg-indigo-700 p-2 rounded-full transition-colors flex items-center justify-center">
                                    <i class="fas fa-shopping-cart"></i>
                                    <span wire:loading wire:target="addToCart({{ $product->id }})" class="ml-1">
                                        <i class="fas fa-spinner fa-spin"></i>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full text-center py-12">
                        <i class="fas fa-box-open text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">No products available at this time</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </main>
    </div>
    @endguest

    {{-- Authenticated User View --}}
    @auth
    <aside class="w-64 bg-white border-r border-gray-200 p-6 fixed top-0 left-0 h-screen z-30">
        <div class="flex items-center mb-8">
            <i class="fas fa-gem text-2xl text-indigo-600 mr-3"></i>
            <h2 class="text-xl font-semibold text-gray-800">Dashboard</h2>
        </div>

        <ul class="space-y-1">
            @role('admin')
            <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-2 mt-6">Administration</h3>
            <li>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-indigo-50 transition-colors {{ request()->is('admin/dashboard') ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-gray-700' }}">
                    <i class="fas fa-tachometer-alt text-indigo-500 mr-3"></i>
                    Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('admin.products.index') }}" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-indigo-50 transition-colors {{ request()->is('admin/products*') ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-gray-700' }}">
                    <i class="fas fa-boxes text-indigo-500 mr-3"></i>
                    Products
                </a>
            </li>
            <li>
                <a href="{{ route('admin.orders') }}" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-indigo-50 transition-colors {{ request()->is('admin/orders*') ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-gray-700' }}">
                    <i class="fas fa-clipboard-list text-indigo-500 mr-3"></i>
                    Orders
                </a>
            </li>
            <li>
                <a href="{{ route('admin.users') }}" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-indigo-50 transition-colors {{ request()->is('admin/users*') ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-gray-700' }}">
                    <i class="fas fa-users-cog text-indigo-500 mr-3"></i>
                    Users
                </a>
            </li>
            @endrole

            @role('customer')
            <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-2 mt-6">My Account</h3>

            <li>
                <a href="{{ route('Home') }}" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-indigo-50 transition-colors {{ request()->is('/') ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-gray-700' }}">
                    <i class="fas fa-home text-indigo-500 mr-3"></i>
                    Dashboard Home
                </a>
            </li>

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
                    My Cart <span class="ml-auto bg-indigo-600 text-white text-xs px-2 py-0.5 rounded-full">{{ $cartItemsCount ?? 0 }}</span>
                </a>
            </li>

            <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-2 mt-6">Wishlist</h3>
            <li>
                <a href="{{ route('customer.wishlist') }}" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-indigo-50 transition-colors {{ request()->is('customer/wishlist') ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-gray-700' }}">
                    <i class="fas fa-heart text-red-500 mr-3"></i>
                    My Wishlist
                    <span class="ml-auto bg-pink-500 text-white text-xs px-2 py-0.5 rounded-full">{{ $wishlistCount ?? 0 }}</span>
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

                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" placeholder="Search products..." wire:model.debounce.300ms="search"
                            class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 w-64 text-sm">
                    </div>

                    <a href="{{ route('customer.cart') }}" class="relative text-gray-600 hover:text-indigo-600">
                        <i class="fas fa-shopping-cart text-xl"></i>
                        <span class="absolute -top-2 -right-2 bg-indigo-600 text-white text-xs font-bold px-1.5 py-0.5 rounded-full">
                            {{ $cartItemsCount ?? 0 }}
                        </span>
                    </a>

                    <a href="{{ route('customer.wishlist') }}" class="relative text-gray-600 hover:text-indigo-600">
                        <i class="fas fa-heart text-xl"></i>
                        <span class="absolute -top-2 -right-2 bg-pink-500 text-white text-xs font-bold px-1.5 py-0.5 rounded-full">
                            {{ $wishlistCount ?? 0 }}
                        </span>
                    </a>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto mt-16 p-8">
            {{-- Hero Banner --}}
            <div class="relative mb-10 rounded-xl overflow-hidden h-96 bg-cover bg-center" style="background-image: url('{{ asset('images/hero-banner.jpg') }}')">
                <div class="absolute inset-0 bg-gradient-to-r from-indigo-900/70 to-indigo-700/70"></div>
                <div class="absolute inset-0 flex items-center justify-center text-center px-8">
                    <div class="max-w-2xl">
                        <h1 class="text-4xl font-bold text-white mb-4">
                            <i class="fas fa-crown text-amber-300 mr-3"></i>Premium Technology
                        </h1>
                        <p class="text-xl text-indigo-100 mb-8">
                            Experience luxury redefined with our curated collection
                        </p>
                        <div class="flex justify-center space-x-4">
                            <a href="#products-section" class="bg-white text-indigo-700 px-6 py-3 rounded-lg font-medium flex items-center hover:bg-gray-50 transition-colors">
                                <i class="fas fa-shopping-bag mr-2"></i>Shop Now
                            </a>
                            <a href="#products-section" class="border-2 border-white text-white px-6 py-3 rounded-lg font-medium flex items-center hover:bg-white/10 transition-colors">
                                <i class="fas fa-eye mr-2"></i>View Collections
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Products Section --}}
            <div id="products-section" class="mb-12">
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-2xl font-semibold text-gray-800 flex items-center">
                        <i class="fas fa-box-open text-indigo-600 mr-3"></i>Featured Products
                    </h2>
                    <a href="#products-section" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium flex items-center">
                        View All <i class="fas fa-chevron-right ml-1 text-xs"></i>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @forelse ($products as $product)
                    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden transition-transform hover:shadow-md hover:-translate-y-1">
                        <div class="relative">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                class="w-full h-56 object-cover">
                            <button wire:click="toggleWishlist({{ $product->id }})"
                                    wire:loading.attr="disabled"
                                    class="absolute top-3 right-3 bg-white/90 p-2 rounded-full shadow-md hover:bg-red-50 transition-colors">
                                <i class="{{ $product->isInWishlist ? 'fas' : 'far' }} fa-heart {{ $product->isInWishlist ? 'text-red-500' : 'text-gray-400' }} hover:text-red-500"></i>
                                <span wire:loading wire:target="toggleWishlist({{ $product->id }})" class="ml-1">
                                    <i class="fas fa-spinner fa-spin"></i>
                                </span>
                            </button>
                        </div>
                        <div class="p-5">
                            <h3 class="font-medium text-gray-800 mb-1">{{ $product->name }}</h3>
                            <p class="text-sm text-gray-500 mb-4">{{ Str::limit($product->description, 50) }}</p>
                            <div class="flex justify-between items-center">
                                <span class="font-bold text-indigo-600">₦{{ number_format($product->price, 2) }}</span>
                                <button wire:click="addToCart({{ $product->id }})"
                                        wire:loading.attr="disabled"
                                        class="text-white bg-indigo-600 hover:bg-indigo-700 p-2 rounded-full transition-colors flex items-center justify-center">
                                    <i class="fas fa-shopping-cart"></i>
                                    <span wire:loading wire:target="addToCart({{ $product->id }})" class="ml-1">
                                        <i class="fas fa-spinner fa-spin"></i>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full text-center py-12">
                        <i class="fas fa-box-open text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">No products available at this time</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </main>
    </div>
    @endauth
</div>

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@endpush

@push('scripts')
<script>
    document.addEventListener('livewire:load', function () {
        // Cart notifications
        Livewire.on('cartUpdated', (message) => {
            Toastify({
                text: message || 'Cart updated successfully',
                duration: 3000,
                close: true,
                gravity: "top",
                position: "right",
                backgroundColor: "#4f46e5",
            }).showToast();
        });

        Livewire.on('cartError', (message) => {
            Toastify({
                text: message || 'An error occurred',
                duration: 3000,
                close: true,
                gravity: "top",
                position: "right",
                backgroundColor: "#ef4444",
            }).showToast();
        });

        // Wishlist notifications
        Livewire.on('wishlistUpdated', (message) => {
            Toastify({
                text: message || 'Wishlist updated successfully',
                duration: 3000,
                close: true,
                gravity: "top",
                position: "right",
                backgroundColor: "#ec4899",
            }).showToast();
        });

        Livewire.on('wishlistError', (message) => {
            Toastify({
                text: message || 'Wishlist error occurred',
                duration: 3000,
                close: true,
                gravity: "top",
                position: "right",
                backgroundColor: "#ef4444",
            }).showToast();
        });
    });
</script>
@endpush
