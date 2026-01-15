<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success - Coffee Shop</title>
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

    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="max-w-2xl w-full bg-white rounded-2xl shadow-xl p-8 md:p-12 text-center">
            <!-- Success Icon -->
            <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            <h1 class="text-4xl font-bold text-[#6B5437] font-display mb-4">Order Placed Successfully!</h1>
            <p class="text-lg text-[#A0826D] mb-8">Thank you for your order. We'll process it shortly.</p>

            <!-- Order Details -->
            <div class="bg-[#FFF8F0] rounded-xl p-6 mb-8 text-left">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-[#A0826D] mb-1">Order Number</p>
                        <p class="font-bold text-[#6B5437] text-xl">{{ $order->order_number }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-[#A0826D] mb-1">Order Date</p>
                        <p class="font-semibold text-[#6B5437]">{{ $order->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-[#A0826D] mb-1">Total Amount</p>
                        <p class="font-bold text-[#8B6F47] text-xl">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-[#A0826D] mb-1">Status</p>
                        <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold {{ $order->status_color }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="text-left mb-8">
                <h3 class="font-bold text-[#6B5437] mb-4 text-lg">Order Items</h3>
                <div class="space-y-3">
                    @foreach($order->items as $item)
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="font-semibold text-[#6B5437]">{{ $item->product_name }}</p>
                                <p class="text-sm text-[#A0826D]">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                            </div>
                            <p class="font-bold text-[#8B6F47]">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Actions -->
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('orders.show', $order->id) }}" class="flex-1 bg-gradient-to-r from-[#8B6F47] to-[#6B5437] text-white px-6 py-3 rounded-xl hover:shadow-lg transition-all duration-300 font-semibold text-center">
                    View Order Details
                </a>
                <a href="{{ route('menu') }}" class="flex-1 bg-[#F5EDE0] text-[#8B6F47] px-6 py-3 rounded-xl hover:bg-[#E8DCC8] transition font-semibold text-center">
                    Continue Shopping
                </a>
            </div>
        </div>
    </div>

</body>
</html>
