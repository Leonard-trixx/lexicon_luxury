<div class="flex h-screen overflow-hidden">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
    @guest
            <!-- Sidebar -->
            <aside class="w-64 bg-white p-6 shadow-md fixed top-0 left-0 h-screen z-30">
                <h2 class="text-xl font-bold text-gray-800 mb-6">Categories</h2>
                <ul class="space-y-4 overflow-y-auto">
                    <li>
                        <button wire:click="filterByCategory(null)"
                            class="w-full text-left px-3 py-2 rounded hover:bg-blue-100 {{ is_null($selectedCategory) ? 'bg-blue-50 font-semibold text-blue-600' : 'text-gray-700' }}">
                            All Products
                        </button>
                    </li>
                    @foreach ($categories as $category)
                        <li>
                            <button wire:click="filterByCategory('{{ $category->id }}')"
                                class="w-full text-left px-3 py-2 rounded hover:bg-blue-100 {{ $selectedCategory == $category->id ? 'bg-blue-50 font-semibold text-blue-600' : 'text-gray-700' }}">
                                {{ $category->name }}
                            </button>
                        </li>
                    @endforeach
                </ul>
            </aside>

            <!-- Main Wrapper -->
            <div class="flex-1 ml-64 flex flex-col">
                <!-- Navbar -->
                <header class="shadow-md bg-white fixed top-0 left-64 right-0 z-20 px-6 py-4">
                    <nav class="flex justify-between items-center">
                        <div class="text-3xl font-extrabold text-gray-800">Lexicon Luxury</div>
                        <div class="flex items-center space-x-4">
                            <input type="text" placeholder="Search products..." wire:model.debounce.300ms="search"
                                class="p-2 border rounded w-48">
                            <a href="/login" class="text-gray-700 hover:text-gray-900">Login</a>
                            <a href="/register" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Register</a>
                        </div>
                    </nav>
                </header>

                <!-- Scrollable Content Area -->
                <main class="flex-1 overflow-y-auto mt-20 p-6 bg-gray-50">
                    <!-- Hero -->
                    <div class="relative mb-8 h-64 sm:h-80 md:h-[400px] lg:h-[500px] rounded-lg shadow-md overflow-hidden">
                        <div class="absolute inset-0 bg-cover bg-center scale-110 filter blur-sm"
                            style="background-image: url('{{ asset('images/hero-banner.jpg') }}');"></div>
                        <div class="absolute inset-0 bg-opacity-40"></div>
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-4">
                            <h1 class="text-white text-4xl font-bold">Premium Tech</h1>
                            <p class="text-white mt-2">Unbeatable deals. Unmatched quality.</p>
                            <div class="mt-4 space-x-2">
                                <a href="#products-section" class="bg-white text-blue-600 px-4 py-2 rounded">Shop Now</a>
                                <a href="#products-section" class="border border-white text-white px-4 py-2 rounded">View
                                    Collections</a>
                            </div>
                        </div>
                    </div>

                    <!-- Product Grid -->
                    <div id="products-section" class="bg-gray-100 p-4 sm:p-8 rounded-lg shadow">
                        <h1 class="text-3xl font-bold text-gray-800 mb-8 text-center">All Products</h1>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                            @forelse ($products as $product)
                                <div class="bg-white rounded-xl shadow hover:shadow-lg transition">
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                        class="w-full h-48 object-cover rounded-t-xl">
                                    <div class="p-4">
                                        <h3 class="font-semibold text-lg text-gray-800 truncate">{{ $product->name }}</h3>
                                        <p class="text-sm text-gray-500 mb-3">
                                            {{ Str::limit($product->description, 60) }}
                                        </p>
                                        <div class="flex items-center justify-between">
                                            <span class="text-green-600 font-bold">₦{{ number_format($product->price, 2) }}</span>
                                            <div class="flex space-x-2">
                                                <button title="Add to Cart"
                                                    class="text-blue-600 hover:text-blue-800 text-lg px-2 py-1 rounded">
                                                    <i class="fas fa-shopping-cart"></i>
                                                </button>
                                                <button title="Add to Wishlist"
                                                    class="text-gray-500 hover:text-red-500 text-lg px-2 py-1 rounded">
                                                    <i class="far fa-heart"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-gray-600 col-span-full text-center">No products available.</p>
                            @endforelse
                        </div>

                        <div class="mt-4 text-right">
                            <a href="/#products-section" class="text-blue-600 hover:underline">View All Products →</a>
                        </div>
                    </div>
                </main>
            </div>
        </div>
    @endguest

@auth
    <!-- Sidebar -->
    <aside class="w-64 bg-white p-6 shadow-md fixed top-0 left-0 h-screen z-30">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Dashboard</h2>
        <ul class="space-y-3 overflow-y-auto text-gray-700">

            {{-- Admin Permissions --}}
            @role('admin')
            <li>
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-2 px-3 py-2 rounded hover:bg-blue-100">
                    <i class="fas fa-tachometer-alt"></i> Admin Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('admin.products') }}" class="flex items-center gap-2 px-3 py-2 rounded hover:bg-blue-100">
                    <i class="fas fa-box-open"></i> Manage Products
                </a>
            </li>
            <li>
                <a href="{{ route('admin.orders') }}" class="flex items-center gap-2 px-3 py-2 rounded hover:bg-blue-100">
                    <i class="fas fa-clipboard-list"></i> Manage Orders
                </a>
            </li>
            <li>
                <a href="{{ route('admin.users') }}" class="flex items-center gap-2 px-3 py-2 rounded hover:bg-blue-100">
                    <i class="fas fa-users-cog"></i> Manage Users
                </a>
            </li>
            @endrole

            {{-- Customer Permissions --}}
            @role('customer')
            <li>
                <a href="{{ route('customer.orders') }}" class="block px-4 py-2 hover:bg-gray-100">My Orders</a>
            </li>
            <li>
                <a href="{{ route('customer.profile') }}" class="block px-4 py-2 hover:bg-gray-100">Profile</a>
            </li>

            @endrole

        </ul>
    </aside>


    <!-- Main Wrapper -->
    <div class="flex-1 ml-64 flex flex-col">
        <!-- Navbar -->
        <header class="shadow-md bg-white fixed top-0 left-64 right-0 z-20 px-6 py-4">
            <nav class="flex justify-between items-center">
                <div class="text-3xl font-extrabold text-gray-800">Lexicon Luxury</div>
                <div class="flex items-center space-x-6">
                    <!-- Authenticated User Greeting -->
                    <span class="bg-blue-100 text-blue-700 font-semibold px-3 py-1 rounded-full shadow-sm">
                        👋 Hello, {{ Auth::user()->name }}
                    </span>

                    <!-- Search Bar -->
                    <form action="#" method="GET" class="relative w-64">
                        <input type="text" name="search" placeholder="Search products..."
                            class="w-full pl-10 pr-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm text-gray-800" />
                        <i class="fas fa-search absolute left-3 top-2.5 text-gray-400"></i>
                    </form>

                    <!-- Cart Icon with Count -->
                    <a href="#" class="relative text-gray-600 hover:text-blue-600 transition duration-200">
                        <i class="fas fa-shopping-cart text-xl"></i>
                        <span
                            class="absolute -top-2 -right-2 bg-red-600 text-white text-xs font-bold px-1.5 py-0.5 rounded-full">
                            0
                        </span>
                    </a>

                    <!-- Logout Button -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-red-600 hover:text-red-800">Logout</button>
                    </form>
                </div>
            </nav>
        </header>

        <!-- Scrollable Content Area -->
        <main class="flex-1 overflow-y-auto mt-20 p-6 bg-gray-50">
            <!-- Hero -->
            <div class="relative mb-8 h-64 sm:h-80 md:h-[400px] lg:h-[500px] rounded-lg shadow-md overflow-hidden">
                <div class="absolute inset-0 bg-cover bg-center scale-110 filter blur-sm"
                    style="background-image: url('{{ asset('images/hero-banner.jpg') }}');"></div>
                <div class="absolute inset-0 bg-opacity-40"></div>
                <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-4">
                    <h1 class="text-white text-4xl font-bold">Premium Tech</h1>
                    <p class="text-white mt-2">Unbeatable deals. Unmatched quality.</p>
                    <div class="mt-4 space-x-2">
                        <a href="#products-section" class="bg-white text-blue-600 px-4 py-2 rounded">Shop Now</a>
                        <a href="#products-section" class="border border-white text-white px-4 py-2 rounded">View
                            Collections</a>
                    </div>
                </div>
            </div>

            <!-- Product Grid -->
            <div id="products-section" class="bg-gray-100 p-4 sm:p-8 rounded-lg shadow">
                <h1 class="text-3xl font-bold text-gray-800 mb-8 text-center">All Products</h1>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    @forelse ($products as $product)
                        <div class="bg-white rounded-xl shadow hover:shadow-lg transition">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                class="w-full h-48 object-cover rounded-t-xl">
                            <div class="p-4">
                                <h3 class="font-semibold text-lg text-gray-800 truncate">{{ $product->name }}</h3>
                                <p class="text-sm text-gray-500 mb-3">
                                    {{ Str::limit($product->description, 60) }}
                                </p>
                                <div class="flex items-center justify-between">
                                    <span class="text-green-600 font-bold">₦{{ number_format($product->price, 2) }}</span>
                                    <div class="flex space-x-2">
                                        <button title="Add to Cart"
                                            class="text-blue-600 hover:text-blue-800 text-lg px-2 py-1 rounded">
                                            <i class="fas fa-shopping-cart"></i>
                                        </button>
                                        <button title="Add to Wishlist"
                                            class="text-gray-500 hover:text-red-500 text-lg px-2 py-1 rounded">
                                            <i class="far fa-heart"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-600 col-span-full text-center">No products available.</p>
                    @endforelse
                </div>

                <div class="mt-4 text-right">
                    <a href="/#products-section" class="text-blue-600 hover:underline">View All Products →</a>
                </div>
            </div>
        </main>
    </div>
    </div>
@endauth
