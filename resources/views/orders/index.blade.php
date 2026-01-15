<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>My Orders - Coffee Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        .font-display { font-family: 'Playfair Display', serif; }
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#FFF8F0]">

    <!-- Navigation -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-[#8B6F47] to-[#6B5437] rounded-full flex items-center justify-center">
                        <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M2,21H20V19H2M20,8H18V5H20M20,3H4V13A4,4 0 0,0 8,17H14A4,4 0 0,0 18,13V10H20A2,2 0 0,0 22,8V5C22,3.89 21.1,3 20,3Z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-[#6B5437] font-display">Coffee Shop</h1>
                        <p class="text-xs text-[#A0826D]">Artisan Coffee & Treats</p>
                    </div>
                </div>
                <div class="flex items-center space-x-6">
                    <a href="{{ url('/') }}" class="text-[#6B5437] hover:text-[#8B6F47] font-medium transition">Home</a>
                    <a href="{{ route('menu') }}" class="text-[#6B5437] hover:text-[#8B6F47] font-medium transition">Menu</a>
                    <a href="{{ route('cart.index') }}" class="text-[#6B5437] hover:text-[#8B6F47] font-medium transition">Cart</a>
                    <a href="{{ route('orders.index') }}" class="text-[#8B6F47] font-semibold border-b-2 border-[#8B6F47]">My Orders</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-[#6B5437] hover:text-[#8B6F47] font-medium transition">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-[#6B5437] hover:text-[#8B6F47] font-medium transition">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Orders Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-[#6B5437] font-display mb-2">My Orders</h1>
            <p class="text-[#A0826D]">Track and manage your coffee shop orders</p>
        </div>

        @guest
            <div class="bg-white rounded-2xl shadow-md p-12 text-center">
                <div class="w-24 h-24 bg-[#E8DCC8] rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-[#A0826D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-[#6B5437] mb-2 font-display">Login Required</h3>
                <p class="text-[#A0826D] mb-6">Please login to view your order history</p>
                <a href="{{ route('login') }}" class="inline-block bg-gradient-to-r from-[#8B6F47] to-[#6B5437] text-white px-8 py-3 rounded-xl hover:shadow-lg transition-all duration-300 font-medium">
                    Login Now
                </a>
            </div>
        @else
            @if($orders->isEmpty())
                <div class="bg-white rounded-2xl shadow-md p-12 text-center">
                    <div class="w-24 h-24 bg-[#E8DCC8] rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-[#A0826D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-[#6B5437] mb-2 font-display">No Orders Yet</h3>
                    <p class="text-[#A0826D] mb-6">Start ordering your favorite coffee!</p>
                    <a href="{{ route('menu') }}" class="inline-block bg-gradient-to-r from-[#8B6F47] to-[#6B5437] text-white px-8 py-3 rounded-xl hover:shadow-lg transition-all duration-300 font-medium">
                        Browse Menu
                    </a>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($orders as $order)
                        <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-lg transition-shadow">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4">
                                <div>
                                    <div class="flex items-center space-x-3 mb-2">
                                        <h3 class="text-xl font-bold text-[#6B5437] font-display">{{ $order->order_number }}</h3>
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $order->status_color }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $order->payment_status_color }}">
                                            {{ ucfirst($order->payment_status) }}
                                        </span>
                                    </div>
                                    <p class="text-sm text-[#A0826D]">📅 {{ $order->created_at->format('d M Y, H:i') }}</p>
                                    <p class="text-sm text-[#A0826D]">📞 {{ $order->customer_phone }}</p>
                                </div>
                                <div class="mt-4 md:mt-0 text-left md:text-right">
                                    <p class="text-2xl font-bold text-[#8B6F47] font-display mb-2">
                                        Rp {{ number_format($order->total, 0, ',', '.') }}
                                    </p>
                                    <p class="text-sm text-[#A0826D]">{{ $order->items->count() }} items • 🛍️ Pickup</p>
                                </div>
                            </div>

                            <!-- Order Items Preview -->
                            <div class="border-t border-[#E8DCC8] pt-4 mb-4">
                                <div class="flex flex-wrap gap-2">
                                    @foreach($order->items->take(3) as $item)
                                        <span class="px-3 py-1 bg-[#F5EDE0] text-[#6B5437] rounded-full text-sm">
                                            {{ $item->quantity }}x {{ $item->product_name }}
                                        </span>
                                    @endforeach
                                    @if($order->items->count() > 3)
                                        <span class="px-3 py-1 bg-[#F5EDE0] text-[#6B5437] rounded-full text-sm">
                                            +{{ $order->items->count() - 3 }} more
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="flex flex-wrap gap-3">
                                <a href="{{ route('orders.show', $order->id) }}" class="flex-1 sm:flex-none px-6 py-2 bg-gradient-to-r from-[#8B6F47] to-[#6B5437] text-white rounded-xl hover:shadow-lg transition-all duration-300 font-medium text-center">
                                    View Details
                                </a>
                                @if($order->status === 'pending')
                                    <button onclick="cancelOrder({{ $order->id }})" class="px-6 py-2 bg-red-500 text-white rounded-xl hover:bg-red-600 transition font-medium">
                                        Cancel Order
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if($orders->hasPages())
                    <div class="mt-8">
                        {{ $orders->links() }}
                    </div>
                @endif
            @endif
        @endguest
    </div>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        async function cancelOrder(orderId) {
            if (!confirm('Are you sure you want to cancel this order?')) return;

            try {
                const response = await fetch(`/orders/${orderId}/cancel`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    alert(data.message);
                    location.reload();
                } else {
                    alert(data.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Failed to cancel order');
            }
        }
    </script>

</body>
</html>
