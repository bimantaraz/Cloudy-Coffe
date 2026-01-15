<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-[#6B5437] leading-tight font-display">
                    Our Menu
                </h2>
                <p class="text-sm text-[#A0826D] mt-1">Handcrafted beverages and delicious treats</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('cart.index') }}" class="inline-flex items-center px-5 py-2.5 bg-white border-2 border-[#E8DCC8] text-[#6B5437] rounded-xl hover:bg-[#FFF8F0] hover:border-[#8B6F47] transition-all duration-300 font-medium text-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    View Cart
                    @php
                        $cartCount = 0;
                        if (Auth::check()) {
                            $cartCount = \App\Models\Cart::where('user_id', Auth::id())->sum('quantity');
                        } else {
                            $sessionId = Session::get('cart_session_id', Session::getId());
                            $cartCount = \App\Models\Cart::where('session_id', $sessionId)->sum('quantity');
                        }
                    @endphp
                    @if($cartCount > 0)
                        <span class="ml-2 px-2 py-0.5 bg-[#8B6F47] text-white rounded-full text-xs font-bold">{{ $cartCount }}</span>
                    @endif
                </a>
            </div>
        </div>
    </x-slot>

    <!-- Toast Notification -->
    <div id="toast" class="fixed top-20 right-5 z-[9999] opacity-0 translate-y-[-20px] transition-all duration-300"></div>

    <div class="py-8 bg-[#FFF8F0]">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if($products->isEmpty())
                <!-- Empty State -->
                <div class="bg-white rounded-2xl shadow-md p-12 text-center">
                    <div class="w-24 h-24 bg-[#E8DCC8] rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-[#A0826D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-[#6B5437] mb-2 font-display">No Products Available</h3>
                    <p class="text-[#A0826D]">Check back soon for our amazing menu items!</p>
                </div>
            @else
                <!-- Category Tabs -->
                <div class="flex justify-center space-x-4 mb-8 flex-wrap gap-3">
                    <button onclick="filterCategory('all')" class="category-btn active bg-[#8B6F47] text-white px-6 py-3 rounded-full font-medium transition hover:shadow-lg">
                        All Items
                    </button>
                    @foreach($productsByCategory->keys() as $category)
                        <button onclick="filterCategory('{{ $category }}')" class="category-btn bg-[#F5EDE0] text-[#6B5437] px-6 py-3 rounded-full font-medium transition hover:bg-[#E8DCC8]">
                            {{ ucfirst($category) }}
                        </button>
                    @endforeach
                </div>

                <!-- Products Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($products as $product)
                        <div class="product-card bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden group" data-category="{{ $product->category }}">
                            <!-- Product Image -->
                            <div class="relative h-56 bg-gradient-to-br from-[#F5EDE0] to-[#E8DCC8] overflow-hidden">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                         alt="{{ $product->name }}"
                                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <svg class="w-20 h-20 text-[#A0826D]" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M2,21H20V19H2M20,8H18V5H20M20,3H4V13A4,4 0 0,0 8,17H14A4,4 0 0,0 18,13V10H20A2,2 0 0,0 22,8V5C22,3.89 21.1,3 20,3Z"/>
                                        </svg>
                                    </div>
                                @endif

                                <!-- Featured Badge -->
                                @if($product->is_featured)
                                    <div class="absolute top-3 right-3 bg-[#8B6F47] text-white px-3 py-1 rounded-full text-xs font-semibold">
                                        ⭐ Featured
                                    </div>
                                @endif

                                <!-- Stock Badge -->
                                @if($product->stock < 10 && $product->stock > 0)
                                    <div class="absolute top-3 left-3 bg-red-500 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                        Only {{ $product->stock }} left
                                    </div>
                                @elseif($product->stock == 0)
                                    <div class="absolute top-3 left-3 bg-gray-500 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                        Out of Stock
                                    </div>
                                @endif
                            </div>

                            <!-- Product Info -->
                            <div class="p-5">
                                <div class="flex items-start justify-between mb-2">
                                    <h3 class="text-lg font-bold text-[#6B5437] font-display group-hover:text-[#8B6F47] transition">
                                        {{ $product->name }}
                                    </h3>
                                    <span class="text-xs px-2 py-1 bg-[#F5EDE0] text-[#8B6F47] rounded-full font-medium">
                                        {{ ucfirst($product->category) }}
                                    </span>
                                </div>

                                @if($product->description)
                                    <p class="text-sm text-[#A0826D] mb-4 line-clamp-2">
                                        {{ $product->description }}
                                    </p>
                                @endif

                                <!-- Price and Stock -->
                                <div class="mt-4 pt-4 border-t border-[#E8DCC8]">
                                    <div class="flex items-center justify-between mb-4">
                                        <div>
                                            <p class="text-2xl font-bold text-[#8B6F47] font-display">
                                                Rp {{ number_format($product->price, 0, ',', '.') }}
                                            </p>
                                            <p class="text-xs text-[#A0826D]">Stock: {{ $product->stock }}</p>
                                        </div>
                                    </div>

                                    <!-- Quantity Selector -->
                                    @if($product->stock > 0)
                                        <div class="flex items-center justify-between space-x-3">
                                            <!-- Quantity Controls -->
                                            <div class="flex items-center bg-[#F5EDE0] rounded-xl overflow-hidden">
                                                <button
                                                    onclick="decreaseQuantity('product-{{ $product->id }}')"
                                                    class="px-3 py-2 text-[#6B5437] hover:bg-[#E8DCC8] transition font-bold">
                                                    -
                                                </button>
                                                <input
                                                    type="number"
                                                    id="quantity-product-{{ $product->id }}"
                                                    value="1"
                                                    min="1"
                                                    max="{{ $product->stock }}"
                                                    class="w-12 text-center bg-transparent border-0 text-[#6B5437] font-semibold focus:outline-none focus:ring-0"
                                                    onchange="validateQuantity('product-{{ $product->id }}', {{ $product->stock }})"
                                                >
                                                <button
                                                    onclick="increaseQuantity('product-{{ $product->id }}', {{ $product->stock }})"
                                                    class="px-3 py-2 text-[#6B5437] hover:bg-[#E8DCC8] transition font-bold">
                                                    +
                                                </button>
                                            </div>

                                            <!-- Add to Cart Button -->
                                            <button
                                                onclick="addToCart({{ $product->id }}, '{{ $product->name }}')"
                                                class="flex-1 bg-gradient-to-r from-[#8B6F47] to-[#6B5437] text-white px-4 py-2 rounded-xl hover:shadow-lg transition-all duration-300 transform hover:scale-105 font-medium text-sm">
                                                Add to Cart
                                            </button>
                                        </div>
                                    @else
                                        <!-- Sold Out Button -->
                                        <button
                                            disabled
                                            class="w-full bg-gray-400 text-white px-4 py-2 rounded-xl font-medium text-sm cursor-not-allowed opacity-60">
                                            Sold Out
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>

    <style>
        /* Quantity Input */
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        input[type="number"] {
            -moz-appearance: textfield;
        }

        .toast.show {
            opacity: 1 !important;
            transform: translateY(0) !important;
        }
    </style>

    <script>
        // CSRF Token Setup
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        // Increase Quantity
        function increaseQuantity(productId, maxStock) {
            const input = document.getElementById(`quantity-${productId}`);
            const currentValue = parseInt(input.value) || 1;
            if (currentValue < maxStock) {
                input.value = currentValue + 1;
            } else {
                showToast(`Maximum stock available: ${maxStock}`, 'error');
            }
        }

        // Decrease Quantity
        function decreaseQuantity(productId) {
            const input = document.getElementById(`quantity-${productId}`);
            const currentValue = parseInt(input.value) || 1;
            if (currentValue > 1) {
                input.value = currentValue - 1;
            }
        }

        // Validate Quantity Input
        function validateQuantity(productId, maxStock) {
            const input = document.getElementById(`quantity-${productId}`);
            let value = parseInt(input.value) || 1;

            if (value < 1) {
                input.value = 1;
            } else if (value > maxStock) {
                input.value = maxStock;
                showToast(`Maximum stock available: ${maxStock}`, 'error');
            }
        }

        // Add to Cart Function
        async function addToCart(productId, productName) {
            const quantityInput = document.getElementById(`quantity-product-${productId}`);
            const quantity = parseInt(quantityInput.value) || 1;

            try {
                const response = await fetch('{{ route("cart.add") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        quantity: quantity
                    })
                });

                const data = await response.json();

                if (data.success) {
                    showToast(`${quantity}x ${productName} added to cart!`, 'success');

                    // Reset quantity to 1 after successful add
                    quantityInput.value = 1;

                    // Reload to update cart badge in navbar
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    showToast(data.message || 'Failed to add to cart', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showToast('An error occurred. Please try again.', 'error');
            }
        }

        // Show Toast Notification
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            const bgColor = type === 'success' ? 'bg-green-500' : 'bg-red-500';
            const icon = type === 'success'
                ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>'
                : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>';

            toast.innerHTML = `
                <div class="${bgColor} text-white px-6 py-4 rounded-lg shadow-lg flex items-center space-x-3 min-w-[300px]">
                    <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        ${icon}
                    </svg>
                    <span class="font-medium">${message}</span>
                </div>
            `;

            toast.classList.add('show');

            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        // Category Filter
        function filterCategory(category) {
            const cards = document.querySelectorAll('.product-card');
            const buttons = document.querySelectorAll('.category-btn');

            // Update active button
            buttons.forEach(btn => {
                btn.classList.remove('active', 'bg-[#8B6F47]', 'text-white');
                btn.classList.add('bg-[#F5EDE0]', 'text-[#6B5437]');
            });
            event.target.classList.add('active', 'bg-[#8B6F47]', 'text-white');
            event.target.classList.remove('bg-[#F5EDE0]', 'text-[#6B5437]');

            // Filter cards with animation
            cards.forEach(card => {
                if (category === 'all' || card.dataset.category === category) {
                    card.style.display = 'block';
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'scale(1)';
                    }, 10);
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 300);
                }
            });
        }
    </script>
</x-app-layout>
