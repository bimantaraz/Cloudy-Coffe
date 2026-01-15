<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-[#6B5437] leading-tight font-display">
                    Admin Dashboard
                </h2>
                <p class="text-sm text-[#A0826D] mt-1">Overview of your coffee shop</p>
            </div>

            <!-- Quick Actions -->
            <div class="flex gap-3">
                <a href="{{ route('admin.products.create') }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-[#8B6F47] to-[#6B5437] text-white rounded-xl hover:shadow-lg transition-all duration-300 font-medium">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add Product
                </a>
                <a href="{{ route('admin.products.index') }}" class="inline-flex items-center px-4 py-2 bg-white text-[#6B5437] border-2 border-[#E8DCC8] rounded-xl hover:bg-[#FFF8F0] transition-all duration-300 font-medium">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M2,21H20V19H2M20,8H18V5H20M20,3H4V13A4,4 0 0,0 8,17H14A4,4 0 0,0 18,13V10H20A2,2 0 0,0 22,8V5C22,3.89 21.1,3 20,3Z"/>
                    </svg>
                    All Products
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-[#FFF8F0]">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Users -->
                <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition-shadow cursor-pointer">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-[#A0826D] mb-1">Total Users</p>
                            <p class="text-3xl font-bold text-[#6B5437]">{{ $totalUsers }}</p>
                            <a href="{{ route('admin.users') }}" class="text-xs text-[#8B6F47] hover:underline mt-2 inline-block">View all →</a>
                        </div>
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Total Products -->
                <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition-shadow cursor-pointer" onclick="window.location='{{ route('admin.products.index') }}'">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-[#A0826D] mb-1">Total Products</p>
                            <p class="text-3xl font-bold text-[#6B5437]">{{ $totalProducts }}</p>
                            <a href="{{ route('admin.products.index') }}" class="text-xs text-[#8B6F47] hover:underline mt-2 inline-block">Manage products →</a>
                        </div>
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M2,21H20V19H2M20,8H18V5H20M20,3H4V13A4,4 0 0,0 8,17H14A4,4 0 0,0 18,13V10H20A2,2 0 0,0 22,8V5C22,3.89 21.1,3 20,3Z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Total Orders -->
                <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition-shadow cursor-pointer">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-[#A0826D] mb-1">Total Orders</p>
                            <p class="text-3xl font-bold text-[#6B5437]">{{ $totalOrders }}</p>
                            <p class="text-xs text-[#8B6F47] mt-2">All time orders</p>
                        </div>
                        <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Total Revenue -->
                <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition-shadow cursor-pointer">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-[#A0826D] mb-1">Total Revenue</p>
                            <p class="text-2xl font-bold text-[#6B5437]">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                            <p class="text-xs text-green-600 mt-2">● Paid orders only</p>
                        </div>
                        <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Action Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <a href="{{ route('admin.products.create') }}" class="bg-gradient-to-br from-[#8B6F47] to-[#6B5437] text-white rounded-2xl shadow-md p-6 hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg">Add New Product</h3>
                            <p class="text-sm text-white/80">Create a new menu item</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('admin.products.index') }}" class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition-all duration-300 border-2 border-[#E8DCC8] hover:border-[#8B6F47]">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-[#F5EDE0] rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-[#8B6F47]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg text-[#6B5437]">Manage Products</h3>
                            <p class="text-sm text-[#A0826D]">View and edit all items</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('admin.users') }}" class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition-all duration-300 border-2 border-[#E8DCC8] hover:border-[#8B6F47]">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-[#F5EDE0] rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-[#8B6F47]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg text-[#6B5437]">View All Users</h3>
                            <p class="text-sm text-[#A0826D]">Customer management</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Recent Orders -->
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-bold text-[#6B5437] font-display">Recent Orders</h3>
                        <span class="text-sm text-[#A0826D]">Last 10 orders</span>
                    </div>

                    @if($recentOrders->isEmpty())
                        <div class="text-center py-12">
                            <div class="w-16 h-16 bg-[#E8DCC8] rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-[#A0826D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                            </div>
                            <p class="text-[#A0826D]">No orders yet</p>
                        </div>
                    @else
                        <div class="space-y-3">
                            @foreach($recentOrders as $order)
                                <div class="flex items-center justify-between p-3 bg-[#FFF8F0] rounded-xl hover:bg-[#F5EDE0] transition">
                                    <div class="flex-1">
                                        <p class="font-semibold text-[#6B5437] text-sm">{{ $order->order_number }}</p>
                                        <p class="text-xs text-[#A0826D]">{{ $order->customer_name }} • {{ $order->items->count() }} items</p>
                                    </div>
                                    <div class="text-right mr-4">
                                        <p class="font-bold text-[#8B6F47] text-sm">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                                        <p class="text-xs text-[#A0826D]">{{ $order->created_at->diffForHumans() }}</p>
                                    </div>
                                    <div class="flex flex-col gap-1">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $order->status_color }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $order->payment_status_color }}">
                                            {{ ucfirst($order->payment_status) }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Low Stock Products -->
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-bold text-[#6B5437] font-display">Low Stock Alert</h3>
                        <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">
                            {{ $lowStockProducts->count() }} items
                        </span>
                    </div>

                    @if($lowStockProducts->isEmpty())
                        <div class="text-center py-12">
                            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <p class="text-[#A0826D]">All products are well stocked</p>
                        </div>
                    @else
                        <div class="space-y-3">
                            @foreach($lowStockProducts as $product)
                                <div class="flex items-center justify-between p-3 bg-[#FFF8F0] rounded-xl hover:bg-[#F5EDE0] transition">
                                    <div class="flex items-center space-x-3 flex-1">
                                        <div class="w-12 h-12 bg-gradient-to-br from-[#F5EDE0] to-[#E8DCC8] rounded-lg overflow-hidden">
                                            @if($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center">
                                                    <svg class="w-6 h-6 text-[#A0826D]" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M2,21H20V19H2M20,8H18V5H20M20,3H4V13A4,4 0 0,0 8,17H14A4,4 0 0,0 18,13V10H20A2,2 0 0,0 22,8V5C22,3.89 21.1,3 20,3Z"/>
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="font-semibold text-[#6B5437] text-sm">{{ $product->name }}</p>
                                            <p class="text-xs text-[#A0826D]">{{ ucfirst($product->category) }} • Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">
                                            {{ $product->stock }} left
                                        </span>
                                        <a href="{{ route('admin.products.edit', $product->id) }}" class="p-2 bg-[#8B6F47] text-white rounded-lg hover:bg-[#6B5437] transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <a href="{{ route('admin.products.index') }}" class="block text-center mt-4 text-[#8B6F47] hover:text-[#6B5437] font-medium text-sm">
                            Manage All Products →
                        </a>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
