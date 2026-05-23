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
    <body class="font-sans antialiased bg-white">
        <div class="min-h-screen">
            <!-- Navigation -->
            @include('components.public-navbar', ['categories' => $categories])

            <!-- Hero Section with Modern Design -->
            <section class="relative bg-gradient-to-br from-slate-900 via-blue-900 to-blue-800 text-white py-20 sm:py-28 overflow-hidden">
                <div class="absolute inset-0 overflow-hidden">
                    <div class="absolute -top-40 -right-40 w-80 h-80 bg-blue-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse"></div>
                    <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-blue-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse"></div>
                </div>
                <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                        <div class="z-10">
                            <h1 class="text-5xl sm:text-6xl font-bold mb-6 leading-tight">
                                Shop Your <span class="bg-gradient-to-r from-blue-300 to-blue-100 bg-clip-text text-transparent">Favorites</span>
                            </h1>
                            <p class="text-xl text-blue-100 mb-8 leading-relaxed">
                                Discover an amazing collection of products at unbeatable prices. Free shipping on orders over ₹999.
                            </p>
                            <div class="flex flex-col sm:flex-row gap-4">
                                <button class="px-8 py-4 bg-white text-blue-600 font-bold rounded-lg hover:bg-gray-100 transition shadow-lg hover:shadow-2xl transform hover:scale-105">
                                    Shop Now
                                </button>
                                <button class="px-8 py-4 bg-transparent text-white border-2 border-white font-bold rounded-lg hover:bg-white hover:text-blue-600 transition">
                                    View Offers
                                </button>
                            </div>
                        </div>
                        <div class="hidden lg:flex justify-center items-center">
                            <div class="relative">
                                <div class="absolute inset-0 bg-gradient-to-r from-blue-400 to-blue-600 rounded-2xl blur-2xl opacity-30"></div>
                                <div class="relative w-48 h-48 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center shadow-2xl">
                                    <svg class="w-32 h-32 text-white opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Features Bar -->
            <section class="bg-gray-50 border-b border-gray-200 py-8">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-8">
                        <div class="flex items-center space-x-3">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-600 text-white">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                                    </svg>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Free Shipping</h3>
                                <p class="text-gray-600">On orders over ₹999</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-600 text-white">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Easy Returns</h3>
                                <p class="text-gray-600">30-day return policy</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-600 text-white">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Secure Payment</h3>
                                <p class="text-gray-600">100% secure checkout</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Categories Section -->
            <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                @forelse($categories as $category)
                    <section id="category-{{ $category->slug }}" class="mb-20 scroll-mt-20">
                        <!-- Category Header -->
                        <div class="mb-12">
                            <div class="flex items-center justify-between border-b-2 border-blue-600 pb-6">
                                <div class="flex items-center space-x-4">
                                    @if($category->image)
                                        <img src="{{ asset('storage/' . $category->image) }}" 
                                            alt="{{ $category->name }}"
                                            class="w-20 h-20 object-cover rounded-xl shadow-md">
                                    @else
                                        <div class="w-20 h-20 bg-gradient-to-br from-blue-400 to-blue-600 rounded-xl flex items-center justify-center shadow-md">
                                            <span class="text-3xl font-bold text-white">{{ substr($category->name, 0, 1) }}</span>
                                        </div>
                                    @endif
                                    <div>
                                        <h2 class="text-3xl font-bold text-gray-900">{{ $category->name }}</h2>
                                        @if($category->description)
                                            <p class="text-gray-600 text-sm mt-2">{{ $category->description }}</p>
                                        @endif
                                    </div>
                                </div>
                                <a href="#" class="text-blue-600 hover:text-blue-700 font-bold transition text-lg">
                                    View All →
                                </a>
                            </div>
                        </div>

                        <!-- Products Grid -->
                        @if($category->items->count() > 0)
                            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 xl:grid-cols-6 gap-4">
                                @foreach($category->items as $item)
                                    <div class="group relative bg-white rounded-lg shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden border border-gray-100">
                                        <!-- Product Image -->
                                        <div class="relative bg-gray-100 h-40 overflow-hidden rounded-t-lg">
                                            @if($item->image)
                                                <img src="{{ asset('storage/' . $item->image) }}" 
                                                    alt="{{ $item->name }}"
                                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                            @else
                                                <div class="w-full h-full bg-gradient-to-br from-gray-300 to-gray-400 flex items-center justify-center">
                                                    <svg class="w-16 h-16 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                    </svg>
                                                </div>
                                            @endif
                                            
                                            <!-- Badge -->
                                            <div class="absolute top-2 right-2 bg-red-500 text-white px-2 py-1 rounded-full text-xs font-bold">
                                                -17%
                                            </div>

                                            <!-- Quick View Button -->
                                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 transition-all duration-300 flex items-center justify-center opacity-0 group-hover:opacity-100">
                                                <button class="px-6 py-3 bg-white text-blue-600 font-bold rounded-lg hover:bg-gray-100 transition transform scale-75 group-hover:scale-100">
                                                    Quick View
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Product Info -->
                                        <div class="p-2 flex flex-col">
                                            <h3 class="text-sm font-bold text-gray-900 mb-1 line-clamp-2 group-hover:text-blue-600 transition">{{ $item->name }}</h3>
                                            
                                            @if($item->description)
                                                <p class="text-gray-600 text-xs mb-2 line-clamp-1">{{ $item->description }}</p>
                                            @endif

                                            <!-- Rating -->
                                            <div class="flex items-center mb-2">
                                                <div class="flex text-yellow-400">
                                                    @for($i = 0; $i < 5; $i++)
                                                        <svg class="w-3 h-3 fill-current" viewBox="0 0 20 20">
                                                            <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                                                        </svg>
                                                    @endfor
                                                </div>
                                                <span class="text-gray-600 text-xs ml-1">({{ rand(50, 500) }})</span>
                                            </div>

                                            <!-- Price -->
                                            <div class="mb-2 pb-2 border-b border-gray-200">
                                                <div class="flex items-center space-x-1">
                                                    <span class="text-lg font-bold text-blue-600">₹{{ number_format($item->price, 0) }}</span>
                                                    <span class="text-xs text-gray-400 line-through">₹{{ number_format($item->price * 1.2, 0) }}</span>
                                                </div>
                                            </div>

                                            <!-- Add to Cart Button -->
                                            <button onclick="addToCart({{ $item->id }})" class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold py-2 rounded-lg hover:from-blue-700 hover:to-blue-800 transition transform hover:scale-105 flex items-center justify-center space-x-1 shadow-md hover:shadow-lg text-sm mt-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 6.293c-.282.282-.27.953.213 1.097C6.5 20.5 7.588 21 9 21c1.333 0 3 0 5 0s3.667 0 5 0c1.412 0 2.5-.5 2.58-1.61.484-.144.495-.815.213-1.097L17 13M17 13l4-8m-4 8h2"/>
                                                </svg>
                                                <span>Add</span>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl p-12 text-center border border-gray-200">
                                <svg class="w-20 h-20 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                </svg>
                                <p class="text-gray-600 text-xl font-semibold">No products available</p>
                                <p class="text-gray-500 text-sm mt-2">Check back soon!</p>
                            </div>
                        @endif
                    </section>
                @empty
                    <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl p-20 text-center border-2 border-dashed border-gray-300">
                        <svg class="w-24 h-24 text-gray-400 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        <h2 class="text-3xl font-bold text-gray-900 mb-3">No Categories Yet</h2>
                        <p class="text-gray-600 text-lg">Products coming soon! Check back later.</p>
                    </div>
                @endforelse
            </main>

            <!-- CTA Section -->
            <section class="bg-gradient-to-r from-blue-600 to-blue-700 text-white py-16 mt-20">
                <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                    <h2 class="text-4xl font-bold mb-4">Subscribe to Our Newsletter</h2>
                    <p class="text-blue-100 text-lg mb-8">Get exclusive offers, new arrivals, and special discounts!</p>
                    <div class="flex gap-3 max-w-md mx-auto">
                        <input type="email" placeholder="Enter your email" class="flex-1 px-4 py-3 rounded-lg text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <button class="px-8 py-3 bg-white text-blue-600 font-bold rounded-lg hover:bg-gray-100 transition">Subscribe</button>
                    </div>
                </div>
            </section>

            <!-- Footer -->
            <footer class="bg-gray-900 text-gray-300 py-16">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
                        <div>
                            <h3 class="text-white font-bold mb-4 text-lg">About Us</h3>
                            <p class="text-sm leading-relaxed">Your trusted online shopping destination for quality products at unbeatable prices.</p>
                        </div>
                        <div>
                            <h3 class="text-white font-bold mb-4 text-lg">Quick Links</h3>
                            <ul class="space-y-2 text-sm">
                                <li><a href="#" class="hover:text-white transition">Home</a></li>
                                <li><a href="#" class="hover:text-white transition">About</a></li>
                                <li><a href="#" class="hover:text-white transition">Contact</a></li>
                                <li><a href="#" class="hover:text-white transition">Blog</a></li>
                            </ul>
                        </div>
                        <div>
                            <h3 class="text-white font-bold mb-4 text-lg">Customer Support</h3>
                            <ul class="space-y-2 text-sm">
                                <li><a href="#" class="hover:text-white transition">FAQ</a></li>
                                <li><a href="#" class="hover:text-white transition">Shipping Info</a></li>
                                <li><a href="#" class="hover:text-white transition">Returns</a></li>
                                <li><a href="#" class="hover:text-white transition">Track Order</a></li>
                            </ul>
                        </div>
                        <div>
                            <h3 class="text-white font-bold mb-4 text-lg">Contact Info</h3>
                            <ul class="space-y-2 text-sm">
                                <li>📧 support@shop.com</li>
                                <li>📞 +91 XXXX-XXXX</li>
                                <li>🏢 New Delhi, India</li>
                                <li class="pt-2">Follow us on social media!</li>
                            </ul>
                        </div>
                    </div>
                    <div class="border-t border-gray-800 pt-8 text-center text-sm">
                        <p>&copy; 2026 E-Commerce Shop. All rights reserved. | <a href="#" class="hover:text-white">Privacy Policy</a> | <a href="#" class="hover:text-white">Terms & Conditions</a></p>
                    </div>
                </div>
            </footer>
        </div>

        <script>
            function addToCart(itemId) {
                fetch('{{ route('cart.add') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        item_id: itemId,
                        quantity: 1
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        // Show success message
                        const message = document.createElement('div');
                        message.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50';
                        message.innerHTML = `<div class="flex items-center space-x-2">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <span>${data.message}</span>
                        </div>`;
                        document.body.appendChild(message);
                        setTimeout(() => message.remove(), 3000);
                        
                        // Update cart count
                        updateCartCount();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(err => alert('Failed to add item to cart'));
            }

            function updateCartCount() {
                fetch('{{ route('cart.count') }}')
                    .then(res => res.json())
                    .then(data => {
                        const cartBadge = document.querySelector('[data-cart-count]');
                        if (cartBadge) {
                            cartBadge.textContent = data.count;
                        }
                    });
            }

            // Update cart count on page load
            window.addEventListener('load', updateCartCount);
        </script>
    </body>
</html>
