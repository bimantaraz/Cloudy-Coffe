<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - Coffee Shop</title>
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
                    <a href="{{ route('menu') }}" class="text-[#6B5437] hover:text-[#8B6F47] font-medium transition">Menu</a>
                    <a href="{{ route('orders.index') }}" class="text-[#6B5437] hover:text-[#8B6F47] font-medium transition">My Orders</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Order Details Content -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="mb-6">
            <a href="{{ route('orders.index') }}" class="text-[#8B6F47] hover:text-[#6B5437] font-medium inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Back to Orders
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-md p-8">
            <!-- Order Header -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 pb-6 border-b border-[#E8DCC8]">
                <div>
                    <h1 class="text-3xl font-bold text-[#6B5437] font-display mb-2">Order Details</h1>
                    <p class="text-lg text-[#A0826D]">{{ $order->order_number }}</p>
                    <p class="text-sm text-[#A0826D]">{{ $order->created_at->format('d M Y, H:i') }}</p>
                </div>
                <div class="mt-4 md:mt-0 flex gap-2">
                    <span class="px-4 py-2 rounded-full text-sm font-semibold {{ $order->status_color }}">
                        {{ ucfirst($order->status) }}
                    </span>
                    <span class="px-4 py-2 rounded-full text-sm font-semibold {{ $order->payment_status_color }}">
                        {{ ucfirst($order->payment_status) }}
                    </span>
                </div>
            </div>

            <!-- Customer Information -->
            <div class="mb-8">
                <h2 class="text-xl font-bold text-[#6B5437] font-display mb-4">Customer Information</h2>
                <div class="bg-[#FFF8F0] rounded-xl p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-[#A0826D] mb-1">Name</p>
                        <p class="font-semibold text-[#6B5437]">{{ $order->customer_name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-[#A0826D] mb-1">Phone</p>
                        <p class="font-semibold text-[#6B5437]">{{ $order->customer_phone }}</p>
                    </div>
                    @if($order->customer_email)
                        <div>
                            <p class="text-sm text-[#A0826D] mb-1">Email</p>
                            <p class="font-semibold text-[#6B5437]">{{ $order->customer_email }}</p>
                        </div>
                    @endif
                    <div class="md:col-span-2">
                        <p class="text-sm text-[#A0826D] mb-1">Delivery Address</p>
                        <p class="font-semibold text-[#6B5437]">{{ $order->customer_address }}</p>
                    </div>
                    @if($order->notes)
                        <div class="md:col-span-2">
                            <p class="text-sm text-[#A0826D] mb-1">Notes</p>
                            <p class="font-semibold text-[#6B5437]">{{ $order->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Order Items -->
            <div class="mb-8">
                <h2 class="text-xl font-bold text-[#6B5437] font-display mb-4">Order Items</h2>
                <div class="space-y-4">
                    @foreach($order->items as $item)
                        <div class="flex items-center justify-between p-4 bg-[#FFF8F0] rounded-xl">
                            <div class="flex items-center space-x-4">
                                <div class="w-16 h-16 bg-gradient-to-br from-[#F5EDE0] to-[#E8DCC8] rounded-lg overflow-hidden">
                                    @if($item->product && $item->product->image)
                                        <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <div>
                                    <h3 class="font-bold text-[#6B5437]">{{ $item->product_name }}</h3>
                                    <p class="text-sm text-[#A0826D]">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <p class="font-bold text-[#8B6F47] text-lg">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Order Summary -->
            <div class="bg-[#FFF8F0] rounded-xl p-6">
                <h2 class="text-xl font-bold text-[#6B5437] font-display mb-4">Order Summary</h2>
                <div class="space-y-3">
                    <div class="flex justify-between text-[#6B5437]">
                        <span>Subtotal</span>
                        <span class="font-semibold">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-[#6B5437]">
                        <span>Tax (11%)</span>
                        <span class="font-semibold">Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
                    </div>
                    <div class="border-t border-[#E8DCC8] pt-3 flex justify-between text-xl font-bold text-[#6B5437]">
                        <span>Total</span>
                        <span class="text-[#8B6F47]">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
