<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-2xl text-[#6B5437] leading-tight font-display">
                    My Dashboard
                </h2>
                <p class="text-sm text-[#A0826D] mt-1">Welcome back, {{ Auth::user()->name }}! ☕</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('menu') }}" class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-[#8B6F47] to-[#6B5437] text-white rounded-xl hover:shadow-lg transition-all duration-300 font-medium text-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Browse Menu
                </a>
                <a href="{{ route('orders.index') }}" class="inline-flex items-center px-5 py-2.5 bg-white border-2 border-[#E8DCC8] text-[#6B5437] rounded-xl hover:bg-[#FFF8F0] hover:border-[#8B6F47] transition-all duration-300 font-medium text-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    My Orders
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-[#FFF8F0]">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Quick Stats -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Total Orders -->
                <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-lg transition">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-[#8B6F47] to-[#6B5437] rounded-xl flex items-center justify-center shadow-md">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                        </div>
                    </div>
                    @php
                        $totalOrders = \App\Models\Order::where('user_id', Auth::id())->count();
                    @endphp
                    <p class="text-3xl font-bold text-[#6B5437] mb-1">{{ $totalOrders }}</p>
                    <p class="text-sm text-[#A0826D]">Total Orders</p>
                    <a href="{{ route('orders.index') }}" class="text-xs text-[#8B6F47] hover:underline mt-2 inline-block">View all →</a>
                </div>

                <!-- Pending Orders -->
                <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-lg transition">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-[#E8B86D] to-[#D4A574] rounded-xl flex items-center justify-center shadow-md">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    @php
                        $pendingOrders = \App\Models\Order::where('user_id', Auth::id())
                            ->whereIn('status', ['pending', 'processing'])
                            ->count();
                    @endphp
                    <p class="text-3xl font-bold text-[#6B5437] mb-1">{{ $pendingOrders }}</p>
                    <p class="text-sm text-[#A0826D]">Active Orders</p>
                    @if($pendingOrders > 0)
                        <span class="text-xs text-yellow-600 font-medium mt-2 inline-block">● In Progress</span>
                    @else
                        <span class="text-xs text-green-600 font-medium mt-2 inline-block">● No pending orders</span>
                    @endif
                </div>

                <!-- Total Spent -->
                <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-lg transition">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-[#A0826D] to-[#8B6F47] rounded-xl flex items-center justify-center shadow-md">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    @php
                        $totalSpent = \App\Models\Order::where('user_id', Auth::id())
                            ->where('payment_status', 'paid')
                            ->sum('total');
                    @endphp
                    <p class="text-2xl font-bold text-[#6B5437] mb-1">Rp {{ number_format($totalSpent, 0, ',', '.') }}</p>
                    <p class="text-sm text-[#A0826D]">Total Spent</p>
                    <span class="text-xs text-[#8B6F47] font-medium mt-2 inline-block">All time</span>
                </div>

            </div>

            <!-- Recent Orders -->
            <div class="bg-white rounded-2xl shadow-md p-6">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="text-xl font-bold text-[#6B5437] font-display">Recent Orders</h3>
                        <p class="text-sm text-[#A0826D]">Your latest purchases</p>
                    </div>
                    <a href="{{ route('orders.index') }}" class="text-sm text-[#8B6F47] hover:text-[#6B5437] font-medium transition">
                        View All →
                    </a>
                </div>

                @php
                    $recentOrders = \App\Models\Order::where('user_id', Auth::id())
                        ->with('items.product')
                        ->latest()
                        ->take(5)
                        ->get();
                @endphp

                @if($recentOrders->isEmpty())
                    <div class="text-center py-12">
                        <div class="w-20 h-20 bg-[#F5EDE0] rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-10 h-10 text-[#A0826D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                        </div>
                        <h4 class="text-lg font-semibold text-[#6B5437] mb-2">No Orders Yet</h4>
                        <p class="text-[#A0826D] mb-6">Start your coffee journey with us!</p>
                        <a href="{{ route('menu') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-[#8B6F47] to-[#6B5437] text-white rounded-xl hover:shadow-lg transition-all duration-300 font-medium">
                            Browse Menu
                        </a>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($recentOrders as $order)
                            <div class="border-2 border-[#E8DCC8] rounded-xl p-4 hover:border-[#8B6F47] hover:shadow-md transition-all duration-300">
                                <div class="flex items-start justify-between mb-3">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-3 mb-2">
                                            <h4 class="font-bold text-[#6B5437]">{{ $order->order_number }}</h4>
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $order->status_color }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $order->payment_status_color }}">
                                                {{ ucfirst($order->payment_status) }}
                                            </span>
                                        </div>
                                        <p class="text-sm text-[#A0826D] mb-3">
                                            📅 {{ $order->created_at->format('d M Y, H:i') }} • {{ $order->created_at->diffForHumans() }}
                                        </p>

                                        <!-- Order Items Preview -->
                                        <div class="flex flex-wrap gap-2 mb-3">
                                            @foreach($order->items->take(3) as $item)
                                                <span class="px-3 py-1 bg-[#F5EDE0] text-[#6B5437] rounded-full text-xs font-medium">
                                                    {{ $item->quantity }}x {{ $item->product_name }}
                                                </span>
                                            @endforeach
                                            @if($order->items->count() > 3)
                                                <span class="px-3 py-1 bg-[#E8DCC8] text-[#8B6F47] rounded-full text-xs font-medium">
                                                    +{{ $order->items->count() - 3 }} more
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="text-right ml-4">
                                        <p class="text-2xl font-bold text-[#8B6F47] mb-3">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                                        <a href="{{ route('orders.show', $order->id) }}" class="inline-block px-4 py-2 bg-gradient-to-r from-[#8B6F47] to-[#6B5437] text-white rounded-lg hover:shadow-lg transition-all duration-300 text-xs font-medium">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Account Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Profile Summary -->
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <h3 class="text-lg font-bold text-[#6B5437] font-display mb-4">Account Information</h3>
                    <div class="space-y-4">
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 bg-gradient-to-br from-[#8B6F47] to-[#6B5437] rounded-xl flex items-center justify-center text-white text-2xl font-bold shadow-md">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="font-semibold text-[#6B5437]">{{ Auth::user()->name }}</p>
                                <p class="text-sm text-[#A0826D]">{{ Auth::user()->email }}</p>
                                <span class="inline-block mt-1 px-3 py-1 bg-[#8B6F47] text-white rounded-full text-xs font-medium">
                                    {{ ucfirst(Auth::user()->role) }}
                                </span>
                            </div>
                        </div>
                        <div class="border-t border-[#E8DCC8] pt-4">
                            <a href="{{ route('profile.edit') }}" class="inline-flex items-center text-sm text-[#8B6F47] hover:text-[#6B5437] font-medium transition">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                Edit Profile
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Shop Info -->
                <div class="bg-gradient-to-br from-[#8B6F47] to-[#6B5437] rounded-2xl shadow-md p-6 text-white">
                    <h3 class="text-lg font-bold mb-4">CLOUDY Coffee Shop</h3>
                    <div class="space-y-3">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <div>
                                <p class="font-medium">Pickup Location</p>
                                <p class="text-sm opacity-90">Jl. Example No. 123<br>Semarang, Central Java</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <p class="font-medium">Opening Hours</p>
                                <p class="text-sm opacity-90">Mon - Sun: 08:00 - 22:00</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <div>
                                <p class="font-medium">Contact</p>
                                <p class="text-sm opacity-90">+62 812-3456-7890</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
