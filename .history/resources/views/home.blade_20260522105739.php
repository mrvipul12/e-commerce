<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Home - E-Commerce Shop</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-50">
        <div class="min-h-screen">
            <!-- Navigation -->
            @include('components.public-navbar', ['categories' => $categories])

            <!-- Hero Section -->
            <section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-16 sm:py-20">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center">
                        <h1 class="text-4xl sm:text-5xl font-bold mb-4">Welcome to Our Store</h1>
                        <p class="text-lg text-blue-100 mb-8">Discover amazing products at great prices</p>
                        <div class="flex justify-center gap-4">
                            <input type="text" 
                                placeholder="Search for products..."
                                class="px-6 py-3 rounded-lg w-full sm:w-96 text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-300">
                            <button class="px-8 py-3 bg-white text-blue-600 font-bold rounded-lg hover:bg-gray-100 transition">
                                Search
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Main Content -->
            <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                @forelse($categories as $category)
                    <section id="category-{{ $category->slug }}" class="mb-16 scroll-mt-20">
                        <!-- Category Header -->
                        <div class="mb-8">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    @if($category->image)
                                        <img src="{{ asset('storage/' . $category->image) }}" 
                                            alt="{{ $category->name }}"
                                            class="w-16 h-16 object-cover rounded-lg">
                                    @else
                                        <div class="w-16 h-16 bg-gradient-to-br from-blue-400 to-blue-600 rounded-lg flex items-center justify-center">
                                            <span class="text-2xl font-bold text-white">{{ substr($category->name, 0, 1) }}</span>
                                        </div>
                                    @endif
                                    <div>
                                        <h2 class="text-3xl font-bold text-gray-900">{{ $category->name }}</h2>
                                        @if($category->description)
                                            <p class="text-gray-600 text-sm mt-1">{{ $category->description }}</p>
                                        @endif
                                    </div>
                                </div>
                                <a href="#" class="text-blue-600 hover:text-blue-700 font-semibold transition">
                                    View All →
                                </a>
                            </div>
                            <div class="h-1 bg-blue-600 w-20 mt-4 rounded"></div>
                        </div>

                        <!-- Products Grid -->
                        @if($category->items->count() > 0)
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                                @foreach($category->items as $item)
                                    <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition transform hover:scale-105 overflow-hidden">
                                        <!-- Product Image -->
                                        <div class="relative bg-gray-200 h-56 overflow-hidden">
                                            @if($item->image)
                                                <img src="{{ asset('storage/' . $item->image) }}" 
                                                    alt="{{ $item->name }}"
                                                    class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full bg-gradient-to-br from-gray-300 to-gray-400 flex items-center justify-center">
                                                    <svg class="w-12 h-12 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                    </svg>
                                                </div>
                                            @endif
                                            <div class="absolute top-3 right-3 bg-blue-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                                                Sale
                                            </div>
                                        </div>

                                        <!-- Product Info -->
                                        <div class="p-4 flex flex-col h-full">
                                            <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2">{{ $item->name }}</h3>
                                            
                                            @if($item->description)
                                                <p class="text-gray-600 text-sm mb-3 line-clamp-2 flex-1">{{ $item->description }}</p>
                                            @endif

                                            <!-- Price -->
                                            <div class="mb-4">
                                                <div class="flex items-center space-x-2">
                                                    <span class="text-2xl font-bold text-blue-600">₹{{ number_format($item->price, 2) }}</span>
                                                    <span class="text-sm text-gray-500 line-through">₹{{ number_format($item->price * 1.2, 2) }}</span>
                                                </div>
                                                <div class="text-xs text-green-600 font-semibold mt-1">Save 17%</div>
                                            </div>

                                            <!-- Rating -->
                                            <div class="flex items-center mb-4">
                                                <div class="flex text-yellow-400">
                                                    @for($i = 0; $i < 5; $i++)
                                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                                            <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                                                        </svg>
                                                    @endfor
                                                </div>
                                                <span class="text-gray-600 text-sm ml-2">({{ rand(50, 500) }} reviews)</span>
                                            </div>

                                            <!-- Add to Cart Button -->
                                            <button class="w-full bg-blue-600 text-white font-bold py-3 rounded-lg hover:bg-blue-700 transition flex items-center justify-center space-x-2">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 6.293c-.282.282-.27.953.213 1.097C6.5 20.5 7.588 21 9 21c1.333 0 3 0 5 0s3.667 0 5 0c1.412 0 2.5-.5 2.58-1.61.484-.144.495-.815.213-1.097L17 13M17 13l4-8m-4 8h2"/>
                                                </svg>
                                                <span>Add to Cart</span>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="bg-gray-100 rounded-lg p-12 text-center">
                                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                </svg>
                                <p class="text-gray-600 text-lg">No products available in this category</p>
                            </div>
                        @endif
                    </section>
                @empty
                    <div class="bg-gray-100 rounded-lg p-16 text-center">
                        <svg class="w-20 h-20 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        <h2 class="text-2xl font-bold text-gray-900 mb-2">No Categories Yet</h2>
                        <p class="text-gray-600">Check back soon for amazing products!</p>
                    </div>
                @endforelse
            </main>

            <!-- Footer -->
            <footer class="bg-gray-900 text-gray-300 mt-16 py-12">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
                        <div>
                            <h3 class="text-white font-bold mb-4">About Us</h3>
                            <p class="text-sm">Your trusted online shopping destination for quality products at unbeatable prices.</p>
                        </div>
                        <div>
                            <h3 class="text-white font-bold mb-4">Quick Links</h3>
                            <ul class="space-y-2 text-sm">
                                <li><a href="#" class="hover:text-white transition">Home</a></li>
                                <li><a href="#" class="hover:text-white transition">About</a></li>
                                <li><a href="#" class="hover:text-white transition">Contact</a></li>
                            </ul>
                        </div>
                        <div>
                            <h3 class="text-white font-bold mb-4">Customer Support</h3>
                            <ul class="space-y-2 text-sm">
                                <li><a href="#" class="hover:text-white transition">FAQ</a></li>
                                <li><a href="#" class="hover:text-white transition">Shipping Info</a></li>
                                <li><a href="#" class="hover:text-white transition">Returns</a></li>
                            </ul>
                        </div>
                        <div>
                            <h3 class="text-white font-bold mb-4">Contact Info</h3>
                            <ul class="space-y-2 text-sm">
                                <li>Email: support@shop.com</li>
                                <li>Phone: +91 XXXX-XXXX</li>
                                <li>Address: India</li>
                            </ul>
                        </div>
                    </div>
                    <div class="border-t border-gray-800 pt-8 text-center text-sm">
                        <p>&copy; 2026 E-Commerce Shop. All rights reserved.</p>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
