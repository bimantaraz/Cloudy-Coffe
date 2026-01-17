<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-[#6B5437] leading-tight font-display">
                    My Orders
                </h2>
                <p class="text-sm text-[#A0826D] mt-1">Track and manage your coffee shop orders</p>
            </div>
            @auth
                <div class="flex gap-3">
                    <a href="{{ route('menu') }}"
                        class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-[#8B6F47] to-[#6B5437] text-white rounded-xl hover:shadow-lg transition-all duration-300 font-medium text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Order More
                    </a>
                </div>
            @endauth
        </div>
    </x-slot>

    <!-- Content -->
    <div class="py-12 bg-[#FFF8F0]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @guest
                <div class="bg-white rounded-2xl shadow-md p-12 text-center">
                    <div class="w-24 h-24 bg-[#E8DCC8] rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-[#A0826D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-[#6B5437] mb-2 font-display">Login Required</h3>
                    <p class="text-[#A0826D] mb-6">Please login to view your order history</p>
                    <a href="{{ route('login') }}"
                        class="inline-block bg-gradient-to-r from-[#8B6F47] to-[#6B5437] text-white px-8 py-3 rounded-xl hover:shadow-lg transition-all duration-300 font-medium">
                        Login Now
                    </a>
                </div>
            @else
                @if ($orders->isEmpty())
                    <div class="bg-white rounded-2xl shadow-md p-12 text-center">
                        <div class="w-24 h-24 bg-[#E8DCC8] rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-12 h-12 text-[#A0826D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-[#6B5437] mb-2 font-display">No Orders Yet</h3>
                        <p class="text-[#A0826D] mb-6">Start ordering your favorite coffee!</p>
                        <a href="{{ route('menu') }}"
                            class="inline-block bg-gradient-to-r from-[#8B6F47] to-[#6B5437] text-white px-8 py-3 rounded-xl hover:shadow-lg transition-all duration-300 font-medium">
                            Browse Menu
                        </a>
                    </div>
                @else
                    <div class="space-y-6">
                        @foreach ($orders as $order)
                            <div
                                class="bg-white rounded-2xl shadow-md p-6 hover:shadow-lg transition-shadow border border-[#E8DCC8]">
                                <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4">
                                    <div>
                                        <div class="flex items-center space-x-3 mb-2">
                                            <h3 class="text-xl font-bold text-[#6B5437] font-display">
                                                {{ $order->order_number }}</h3>
                                            <span
                                                class="px-3 py-1 rounded-full text-xs font-semibold {{ $order->status_color }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                            <span
                                                class="px-3 py-1 rounded-full text-xs font-semibold {{ $order->payment_status_color }}">
                                                {{ ucfirst($order->payment_status) }}
                                            </span>
                                        </div>
                                        <p class="text-sm text-[#A0826D]">📅 {{ $order->created_at->format('d M Y, H:i') }}
                                        </p>
                                        <p class="text-sm text-[#A0826D]">📞 {{ $order->customer_phone }}</p>
                                    </div>
                                    <div class="mt-4 md:mt-0 text-left md:text-right">
                                        <p class="text-2xl font-bold text-[#8B6F47] font-display mb-2">
                                            Rp {{ number_format($order->total, 0, ',', '.') }}
                                        </p>
                                        <p class="text-sm text-[#A0826D]">{{ $order->items->count() }} items • 🛍️ Pickup
                                        </p>
                                    </div>
                                </div>

                                <!-- Order Items Preview -->
                                <div class="border-t border-[#E8DCC8] pt-4 mb-4">
                                    <div class="flex flex-wrap gap-2">
                                        @foreach ($order->items->take(3) as $item)
                                            <span class="px-3 py-1 bg-[#F5EDE0] text-[#6B5437] rounded-full text-sm">
                                                {{ $item->quantity }}x {{ $item->product_name }}
                                            </span>
                                        @endforeach
                                        @if ($order->items->count() > 3)
                                            <span class="px-3 py-1 bg-[#F5EDE0] text-[#6B5437] rounded-full text-sm">
                                                +{{ $order->items->count() - 3 }} more
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="flex flex-wrap gap-3">
                                    <a href="{{ route('orders.show', $order->id) }}"
                                        class="flex-1 sm:flex-none px-6 py-2 bg-gradient-to-r from-[#8B6F47] to-[#6B5437] text-white rounded-xl hover:shadow-lg transition-all duration-300 font-medium text-center shadow-sm">
                                        View Details
                                    </a>
                                    @if ($order->status === 'pending')
                                        <button onclick="cancelOrder({{ $order->id }})"
                                            class="px-6 py-2 bg-red-500 text-white rounded-xl hover:bg-red-600 transition font-medium shadow-sm">
                                            Cancel Order
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    @if ($orders->hasPages())
                        <div class="mt-8">
                            {{ $orders->links() }}
                        </div>
                    @endif
                @endif
            @endguest
        </div>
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
</x-app-layout>
