<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Checkout - CLOUDY Coffee</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:400,700|inter:300,400,500,600,700" rel="stylesheet" />
    <style>
        .font-display { font-family: 'Playfair Display', serif; }
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#FFF8F0]">

    <!-- Navigation -->
    <nav class="fixed w-full bg-[#FFF8F0]/95 backdrop-blur-sm z-50 border-b border-[#E8DCC8]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">

                <!-- Logo -->
                <div class="flex-shrink-0">
                    <a href="{{ url('/') }}" class="flex flex-col">
                        <h1 class="text-3xl font-display font-bold text-[#8B6F47]">CLOUDY</h1>
                        <p class="text-xs text-[#A0826D] -mt-1">Premium Coffee</p>
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ url('/') }}" class="text-[#8B6F47] hover:text-[#6B5437] transition font-medium">Home</a>
                    <a href="{{ route('menu') }}" class="text-[#8B6F47] hover:text-[#6B5437] transition font-medium">Menu</a>
                    <a href="{{ route('cart.index') }}" class="text-[#8B6F47] hover:text-[#6B5437] transition font-medium">Cart</a>
                    @auth
                        <a href="{{ route('orders.index') }}" class="text-[#8B6F47] hover:text-[#6B5437] transition font-medium">My Orders</a>
                    @endauth
                </div>

                <!-- Auth Buttons -->
                <div class="hidden md:flex items-center space-x-4">
                    @auth
                        <a href="{{ url('dashboard') }}" class="px-6 py-2.5 bg-[#8B6F47] text-white rounded-full hover:bg-[#6B5437] transition font-medium">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-[#8B6F47] hover:text-[#6B5437] transition font-medium">Login</a>
                        <a href="{{ route('register') }}" class="px-6 py-2.5 bg-[#8B6F47] text-white rounded-full hover:bg-[#6B5437] transition font-medium">Sign Up</a>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden text-[#8B6F47]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden border-t border-[#E8DCC8] bg-[#FFF8F0] pb-4">
                <div class="px-4 pt-2 pb-3 space-y-2">
                    <a href="{{ url('/') }}" class="block py-2 text-[#8B6F47] hover:text-[#6B5437] transition font-medium">Home</a>
                    <a href="{{ route('menu') }}" class="block py-2 text-[#8B6F47] hover:text-[#6B5437] transition font-medium">Menu</a>
                    <a href="{{ route('cart.index') }}" class="block py-2 text-[#8B6F47] hover:text-[#6B5437] transition font-medium">Cart</a>
                    @auth
                        <a href="{{ route('orders.index') }}" class="block py-2 text-[#8B6F47] hover:text-[#6B5437] transition font-medium">My Orders</a>
                        <a href="{{ url('dashboard') }}" class="block py-2 text-[#8B6F47] hover:text-[#6B5437] transition font-medium">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="block py-2 text-[#8B6F47] hover:text-[#6B5437] transition font-medium">Login</a>
                        <a href="{{ route('register') }}" class="block py-2 text-[#8B6F47] hover:text-[#6B5437] transition font-medium">Sign Up</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Checkout Content -->
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 pt-28">
        <h1 class="text-4xl font-bold text-[#6B5437] font-display mb-2">Checkout</h1>
        <p class="text-[#A0826D] mb-8">🛍️ Ready for pickup at our store</p>

        <form action="{{ route('orders.process') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            @csrf

            <!-- Customer Information -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Pickup Notice -->
                <div class="bg-blue-50 border-2 border-blue-200 rounded-2xl p-6">
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-blue-900 mb-1">Pickup Order</h3>
                            <p class="text-sm text-blue-800">Your order will be ready for pickup at our store. We'll notify you via phone when it's ready!</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-md p-6">
                    <h2 class="text-2xl font-bold text-[#6B5437] font-display mb-6">Customer Information</h2>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-[#6B5437] mb-2">Full Name *</label>
                            <input type="text" name="customer_name" required
                                value="{{ old('customer_name', auth()->user()->name ?? '') }}"
                                class="w-full px-4 py-3 border border-[#E8DCC8] rounded-xl focus:ring-2 focus:ring-[#8B6F47] focus:border-transparent"
                                placeholder="John Doe">
                            @error('customer_name')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-[#6B5437] mb-2">Email (Optional)</label>
                                <input type="email" name="customer_email"
                                    value="{{ old('customer_email', auth()->user()->email ?? '') }}"
                                    class="w-full px-4 py-3 border border-[#E8DCC8] rounded-xl focus:ring-2 focus:ring-[#8B6F47] focus:border-transparent"
                                    placeholder="john@example.com">
                                @error('customer_email')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-[#6B5437] mb-2">Phone Number *</label>
                                <input type="tel" name="customer_phone" required
                                    value="{{ old('customer_phone') }}"
                                    class="w-full px-4 py-3 border border-[#E8DCC8] rounded-xl focus:ring-2 focus:ring-[#8B6F47] focus:border-transparent"
                                    placeholder="081234567890">
                                @error('customer_phone')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                                <p class="text-xs text-[#A0826D] mt-1">We'll call you when your order is ready</p>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#6B5437] mb-2">Order Notes (Optional)</label>
                            <textarea name="notes" rows="3"
                                class="w-full px-4 py-3 border border-[#E8DCC8] rounded-xl focus:ring-2 focus:ring-[#8B6F47] focus:border-transparent"
                                placeholder="Any special requests? E.g., less sugar, extra hot, etc.">{{ old('notes') }}</textarea>
                            @error('notes')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <h2 class="text-2xl font-bold text-[#6B5437] font-display mb-6">Order Items</h2>

                    <div class="space-y-4">
                        @foreach($cartItems as $item)
                            <div class="flex items-center justify-between py-3 border-b border-[#E8DCC8] last:border-0">
                                <div class="flex items-center space-x-4">
                                    <div class="w-16 h-16 bg-gradient-to-br from-[#F5EDE0] to-[#E8DCC8] rounded-lg overflow-hidden">
                                        @if($item->product->image)
                                            <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <svg class="w-8 h-8 text-[#A0826D]" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M2,21H20V19H2M20,8H18V5H20M20,3H4V13A4,4 0 0,0 8,17H14A4,4 0 0,0 18,13V10H20A2,2 0 0,0 22,8V5C22,3.89 21.1,3 20,3Z"/>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-[#6B5437]">{{ $item->product->name }}</h3>
                                        <p class="text-sm text-[#A0826D]">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                                <p class="font-bold text-[#8B6F47]">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-md p-6 sticky top-24">
                    <h3 class="text-xl font-bold text-[#6B5437] font-display mb-6">Order Summary</h3>

                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between text-[#6B5437]">
                            <span>Subtotal</span>
                            <span class="font-semibold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-[#6B5437]">
                            <span>Tax (11%)</span>
                            <span class="font-semibold">Rp {{ number_format($tax, 0, ',', '.') }}</span>
                        </div>
                        <div class="border-t border-[#E8DCC8] pt-3 flex justify-between text-lg font-bold text-[#6B5437]">
                            <span>Total</span>
                            <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Pickup Info -->
                    <div class="bg-[#FFF8F0] rounded-xl p-4 mb-6">
                        <div class="flex items-start space-x-3">
                            <svg class="w-5 h-5 text-[#8B6F47] mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <div>
                                <p class="font-semibold text-[#6B5437] text-sm mb-1">Pickup Location</p>
                                <p class="text-xs text-[#A0826D]">CLOUDY Coffee Store<br>Jl. Malioboro No. 123<br>Yogyakarta 55271, Indonesia</p>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-[#8B6F47] to-[#6B5437] text-white px-6 py-4 rounded-xl hover:shadow-lg transition-all duration-300 font-semibold mb-3">
                        Place Order
                    </button>

                    <a href="{{ route('cart.index') }}" class="block w-full text-center bg-[#F5EDE0] text-[#8B6F47] px-6 py-4 rounded-xl hover:bg-[#E8DCC8] transition font-medium">
                        Back to Cart
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Mobile Menu Script -->
    <script>
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>

</body>
</html>
