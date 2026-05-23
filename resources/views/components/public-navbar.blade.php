<nav x-data="{ 
    openMenu: false,
    openCategories: false
}" class="bg-white shadow-md border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Left Side: Logo & Search -->
            <div class="flex items-center space-x-4">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2">
                        <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold text-lg">E</span>
                        </div>
                        <span class="text-xl font-bold text-gray-900 hidden sm:inline">Shop</span>
                    </a>
                </div>

                <!-- Search Bar (hidden on mobile) -->
                <div class="hidden md:flex flex-1 max-w-xs">
                    <input type="text" 
                        placeholder="Search products..."
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                </div>
            </div>

            <!-- Center: Categories Dropdown (hidden on mobile) -->
            <div class="hidden md:flex items-center">
                <div class="relative">
                    <button @click="openCategories = !openCategories" 
                        class="px-4 py-2 text-gray-700 hover:text-blue-600 font-medium transition flex items-center space-x-1">
                        <span>Categories</span>
                        <svg class="w-4 h-4 transition" :class="{'rotate-180': openCategories}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                        </svg>
                    </button>

                    <!-- Categories Dropdown Menu -->
                    <div x-show="openCategories" 
                        @click.outside="openCategories = false"
                        x-transition
                        class="absolute left-0 mt-2 w-48 bg-white border border-gray-200 rounded-lg shadow-lg z-50">
                        <div class="py-2">
                            @forelse($categories ?? [] as $category)
                                <a href="#category-{{ $category->slug }}" 
                                    @click="openCategories = false"
                                    class="block px-4 py-2 text-gray-700 hover:bg-gray-100 hover:text-blue-600 transition">
                                    {{ $category->name }}
                                </a>
                            @empty
                                <div class="px-4 py-2 text-gray-500 text-sm">No categories</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Auth Links & Cart -->
            <div class="flex items-center space-x-4">
                <!-- Cart Icon -->
                <a href="{{ route('cart.index') }}" class="relative text-gray-700 hover:text-blue-600 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 6.293c-.282.282-.27.953.213 1.097C6.5 20.5 7.588 21 9 21c1.333 0 3 0 5 0s3.667 0 5 0c1.412 0 2.5-.5 2.58-1.61.484-.144.495-.815.213-1.097L17 13M17 13l4-8m-4 8h2"/>
                    </svg>
                    <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center" data-cart-count>0</span>
                </a>

                <!-- Auth Links or User Menu -->
                @auth
                    <div class="hidden sm:flex items-center space-x-4">
                        <span class="text-gray-700 text-sm">{{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-gray-700 hover:text-red-600 font-medium transition">
                                Logout
                            </button>
                        </form>
                    </div>

                    <!-- Mobile user menu -->
                    <div class="sm:hidden">
                        <a href="{{ route('profile.edit') }}" class="text-gray-700 hover:text-blue-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </a>
                    </div>
                @else
                    <div class="hidden sm:flex items-center space-x-3">
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 font-medium transition">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">
                            Register
                        </a>
                    </div>
                @endauth

                <!-- Mobile menu button -->
                <button @click="openMenu = !openMenu" class="sm:hidden text-gray-700 hover:text-blue-600">
                    <svg class="w-6 h-6" :class="{'hidden': openMenu, 'inline': !openMenu}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg class="w-6 h-6" :class="{'hidden': !openMenu, 'inline': openMenu}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="openMenu" x-transition class="sm:hidden pb-4 border-t border-gray-200">
            <div class="pt-2">
                <input type="text" 
                    placeholder="Search products..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm mb-3">
            </div>

            <div class="space-y-1">
                @forelse($categories ?? [] as $category)
                    <a href="#category-{{ $category->slug }}" 
                        @click="openMenu = false"
                        class="block px-4 py-2 text-gray-700 hover:bg-gray-100 hover:text-blue-600 transition">
                        {{ $category->name }}
                    </a>
                @empty
                    <div class="px-4 py-2 text-gray-500 text-sm">No categories</div>
                @endforelse
            </div>

            <div class="pt-2 mt-2 border-t border-gray-200">
                @auth
                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 hover:text-blue-600 transition">
                        Profile
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100 hover:text-red-600 transition">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 transition">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="block px-4 py-2 text-blue-600 font-medium">
                        Register
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>
