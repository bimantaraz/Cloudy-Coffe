<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Shopping Cart - Coffee Shop</title>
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
                    <a href="{{ route('cart.index') }}" class="text-[#8B6F47] font-semibold border-b-2 border-[#8B6F47]">Cart</a>
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="text-[#6B5437] hover:text-[#8B6F47] font-medium transition">Admin</a>
                        @else
                            <a href="{{ route('dashboard') }}" class="text-[#6B5437] hover:text-[#8B6F47] font-medium transition">Dashboard</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="text-[#6B5437] hover:text-[#8B6F47] font-medium transition">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Cart Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-4xl font-bold text-[#6B5437] font-display mb-8">Shopping Cart</h1>

        @if($cartItems->isEmpty())
            <!-- Empty Cart -->
            <div class="bg-white rounded-2xl shadow-md p-12 text-center">
                <div class="w-24 h-24 bg-[#E8DCC8] rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-[#A0826D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-[#6B5437] mb-2 font-display">Your cart is empty</h3>
                <p class="text-[#A0826D] mb-6">Add some delicious items from our menu!</p>
                <a href="{{ route('menu') }}" class="inline-block bg-gradient-to-r from-[#8B6F47] to-[#6B5437] text-white px-8 py-3 rounded-xl hover:shadow-lg transition-all duration-300 font-medium">
                    Browse Menu
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Cart Items -->
                <div class="lg:col-span-2 space-y-4">
                    @foreach($cartItems as $item)
                        <div class="bg-white rounded-2xl shadow-md p-6 flex items-center space-x-6 cart-item" data-item-id="{{ $item->id }}">
                            <!-- Product Image -->
                            <div class="w-24 h-24 bg-gradient-to-br from-[#F5EDE0] to-[#E8DCC8] rounded-xl overflow-hidden flex-shrink-0">
                                @if($item->product->image)
                                    <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <svg class="w-10 h-10 text-[#A0826D]" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M2,21H20V19H2M20,8H18V5H20M20,3H4V13A4,4 0 0,0 8,17H14A4,4 0 0,0 18,13V10H20A2,2 0 0,0 22,8V5C22,3.89 21.1,3 20,3Z"/>
                                        </svg>
                                    </div>
                                @endif
                            </div>

                            <!-- Product Details -->
                            <div class="flex-1">
                                <h3 class="text-lg font-bold text-[#6B5437] font-display mb-1">{{ $item->product->name }}</h3>
                                <p class="text-sm text-[#A0826D] mb-2">Rp {{ number_format($item->price, 0, ',', '.') }} each</p>

                                <!-- Quantity Controls -->
                                <div class="flex items-center space-x-3">
                                    <button onclick="updateQuantity({{ $item->id }}, {{ $item->quantity - 1 }})" class="w-8 h-8 bg-[#F5EDE0] text-[#6B5437] rounded-lg hover:bg-[#E8DCC8] transition font-bold">
                                        -
                                    </button>
                                    <span class="quantity-display w-12 text-center font-semibold text-[#6B5437]">{{ $item->quantity }}</span>
                                    <button onclick="updateQuantity({{ $item->id }}, {{ $item->quantity + 1 }})" class="w-8 h-8 bg-[#F5EDE0] text-[#6B5437] rounded-lg hover:bg-[#E8DCC8] transition font-bold">
                                        +
                                    </button>
                                </div>
                            </div>

                            <!-- Subtotal & Remove -->
                            <div class="text-right">
                                <p class="text-xl font-bold text-[#8B6F47] font-display mb-3 item-subtotal">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </p>
                                <button onclick="removeItem({{ $item->id }})" class="text-red-500 hover:text-red-700 transition text-sm font-medium">
                                    Remove
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-md p-6 sticky top-24">
                        <h3 class="text-xl font-bold text-[#6B5437] font-display mb-6">Order Summary</h3>

                        <div class="flex justify-between text-[#6B5437]">
                            <span>Subtotal</span>
                            <span class="font-semibold summary-subtotal">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-[#6B5437]">
                            <span>Tax (11%)</span>
                            <span class="font-semibold summary-tax">Rp {{ number_format($tax, 0, ',', '.') }}</span>
                        </div>
                        <div class="border-t border-[#E8DCC8] pt-3 flex justify-between text-lg font-bold text-[#6B5437]">
                            <span>Total</span>
                            <span class="summary-total">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>

                        <a href="{{ route('orders.checkout') }}" class="block w-full bg-gradient-to-r from-[#8B6F47] to-[#6B5437] text-white px-6 py-4 rounded-xl hover:shadow-lg transition-all duration-300 font-semibold mb-3 mt-4 text-center">
                            Proceed to Checkout
                        </a>


                        <a href="{{ route('menu') }}" class="block w-full text-center bg-[#F5EDE0] text-[#8B6F47] px-6 py-4 rounded-xl hover:bg-[#E8DCC8] transition font-medium">
                            Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        // Update Quantity
        async function updateQuantity(itemId, newQuantity) {
                if (newQuantity < 1) {
                    removeItem(itemId);
                    return;
                }

                try {
                    const response = await fetch(`/cart/${itemId}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ quantity: newQuantity })
                    });

                    if (!response.ok) {
                        const error = await response.json();
                        alert(error.message || 'Failed to update quantity');
                        return;
                    }

                    const data = await response.json();

                    if (data.success) {
                        // Update UI
                        const item = document.querySelector(`[data-item-id="${itemId}"]`);
                        if (item) {
                            item.querySelector('.quantity-display').textContent = newQuantity;
                            item.querySelector('.item-subtotal').textContent = 'Rp ' + data.subtotal;
                        }

                        // Update order summary
                        document.querySelector('.summary-subtotal').textContent = 'Rp ' + data.cartSubtotal;
                        document.querySelector('.summary-tax').textContent = 'Rp ' + data.tax;
                        document.querySelector('.summary-total').textContent = 'Rp ' + data.total;
                    } else {
                        alert(data.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('Failed to update quantity. Please try again.');
                }
            }

            // Remove Item
            async function removeItem(itemId) {
                if (!confirm('Remove this item from cart?')) return;

                try {
                    const response = await fetch(`/cart/${itemId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    });

                    if (!response.ok) {
                        throw new Error('Failed to remove item');
                    }

                    const data = await response.json();

                    if (data.success) {
                        // Reload page to show updated cart
                        window.location.reload();
                    } else {
                        alert(data.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('Failed to remove item. Please try again.');
                }
            }

        // Update Order Summary
        function updateOrderSummary(totalStr) {
            const total = parseFloat(totalStr.replace(/\./g, ''));
            const tax = total * 0.11;
            const grandTotal = total + tax;

            document.getElementById('subtotal').textContent = 'Rp ' + total.toLocaleString('id-ID');
            document.getElementById('tax').textContent = 'Rp ' + Math.round(tax).toLocaleString('id-ID');
            document.getElementById('total').textContent = 'Rp ' + Math.round(grandTotal).toLocaleString('id-ID');
        }
    </script>

</body>
</html>
