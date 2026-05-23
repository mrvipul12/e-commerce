<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Shopping Cart - E-Commerce Shop</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-50">
        <div class="min-h-screen">
            @include('components.public-navbar', ['categories' => []])
            <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="mb-8">
                    <h1 class="text-4xl font-bold text-gray-900">Shopping Cart</h1>
                    <p class="text-gray-600 mt-2">Review your items before checkout</p>
                </div>

                @if($items->count() > 0)
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <div class="lg:col-span-2">
                            <div class="bg-white rounded-2xl shadow-md border border-gray-100">
                                <div class="p-6 border-b border-gray-200">
                                    <h2 class="text-2xl font-bold text-gray-900">{{ $items->count() }} Item(s)</h2>
                                </div>
                                <div class="divide-y divide-gray-200">
                                    @foreach($items as $cartItem)
                                        <div class="p-6 flex gap-6">
                                            <div class="flex-shrink-0">
                                                @if($cartItem->item->image)
                                                    <img src="{{ asset('storage/' . $cartItem->item->image) }}" alt="{{ $cartItem->item->name }}" class="w-24 h-24 object-cover rounded-lg">
                                                @else
                                                    <div class="w-24 h-24 bg-gray-200 rounded-lg flex items-center justify-center">
                                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                        </svg>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="flex-1">
                                                <h3 class="text-lg font-bold text-gray-900">{{ $cartItem->item->name }}</h3>
                                                <p class="text-gray-600 text-sm mt-1">Price: <span class="font-semibold">₹{{ number_format($cartItem->price, 2) }}</span></p>
                                                <div class="mt-4 flex items-center justify-between">
                                                    <div class="flex items-center space-x-2">
                                                        <label class="text-sm text-gray-600">Qty:</label>
                                                        <input type="number" min="1" max="100" value="{{ $cartItem->quantity }}" class="w-16 px-2 py-1 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" data-cart-item-id="{{ $cartItem->id }}" onchange="updateQuantity(this)">
                                                    </div>
                                                    <div class="text-right">
                                                        <p class="text-sm text-gray-600">Subtotal</p>
                                                        <p class="text-xl font-bold text-blue-600">₹{{ number_format($cartItem->subtotal, 2) }}</p>
                                                    </div>
                                                </div>
                                                <button onclick="removeItem({{ $cartItem->id }})" class="mt-4 text-red-600 hover:text-red-700 text-sm font-semibold transition">Remove from Cart</button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="p-6 bg-gray-50 border-t border-gray-200">
                                    <button onclick="clearCart()" class="text-gray-600 hover:text-gray-900 text-sm font-semibold transition">Clear Cart</button>
                                </div>
                            </div>
                        </div>
                        <div class="lg:col-span-1">
                            <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6 sticky top-20">
                                <h2 class="text-2xl font-bold text-gray-900 mb-6">Order Summary</h2>
                                <div class="space-y-4 pb-6 border-b border-gray-200">
                                    <div class="flex justify-between text-gray-700">
                                        <span>Subtotal</span>
                                        <span>₹{{ number_format($cart->total, 2) }}</span>
                                    </div>
                                    <div class="flex justify-between text-gray-700">
                                        <span>Shipping</span>
                                        <span class="text-green-600 font-semibold">FREE</span>
                                    </div>
                                    <div class="flex justify-between text-gray-700">
                                        <span>Tax (0%)</span>
                                        <span>₹0.00</span>
                                    </div>
                                </div>
                                <div class="my-6 flex justify-between items-center">
                                    <span class="text-xl font-bold text-gray-900">Total</span>
                                    <span class="text-2xl font-bold text-blue-600">₹{{ number_format($cart->total, 2) }}</span>
                                </div>
                                <button class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white font-bold py-3 rounded-lg hover:from-blue-700 hover:to-blue-800 transition shadow-md hover:shadow-lg mb-3">Proceed to Checkout</button>
                                <a href="{{ route('home') }}" class="block text-center px-4 py-3 border-2 border-blue-600 text-blue-600 font-bold rounded-lg hover:bg-blue-50 transition">Continue Shopping</a>
                                <p class="text-xs text-gray-600 text-center mt-4">✓ Secure checkout  •  ✓ Free shipping on all orders  •  ✓ Easy returns</p>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-16 text-center">
                        <svg class="w-24 h-24 text-gray-300 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        <h2 class="text-3xl font-bold text-gray-900 mb-3">Your Cart is Empty</h2>
                        <p class="text-gray-600 text-lg mb-8">Start shopping and add your favorite items to your cart!</p>
                        <a href="{{ route('home') }}" class="inline-block px-8 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-bold rounded-lg hover:from-blue-700 hover:to-blue-800 transition shadow-md hover:shadow-lg">Browse Products</a>
                    </div>
                @endif
            </main>
            <footer class="bg-gray-900 text-gray-300 py-12 mt-20">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                    <p>&copy; 2026 E-Commerce Shop. All rights reserved.</p>
                </div>
            </footer>
        </div>
        <script>
            function updateQuantity(input) {
                const cartItemId = input.getAttribute('data-cart-item-id');
                const quantity = parseInt(input.value);
                if (quantity < 1) { input.value = 1; return; }
                fetch(`{{ route('cart.update', '') }}/${cartItemId}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ quantity: quantity })
                }).then(res => res.json()).then(data => {
                    if (data.success) { location.reload(); } else { alert(data.message); }
                });
            }
            function removeItem(cartItemId) {
                if (confirm('Remove this item from cart?')) {
                    fetch(`{{ route('cart.remove', '') }}/${cartItemId}`, {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, }
                    }).then(res => res.json()).then(data => {
                        if (data.success) { location.reload(); } else { alert(data.message); }
                    });
                }
            }
            function clearCart() {
                if (confirm('Clear entire cart? This action cannot be undone.')) {
                    fetch('{{ route('cart.clear') }}', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, }
                    }).then(res => res.json()).then(data => {
                        if (data.success) { location.reload(); } else { alert(data.message); }
                    });
                }
            }
        </script>
    </body>
</html>
