<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-[#6B5437] leading-tight font-display">
                    Order Management
                </h2>
                <p class="text-sm text-[#A0826D] mt-1">Manage customer orders and payments</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-[#FFF8F0]">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Quick Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-[#8B6F47] to-[#6B5437] rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-[#6B5437]">{{ $orders->total() }}</p>
                            <p class="text-sm text-[#A0826D]">Total Orders</p>
                        </div>
                    </div>
                </div>

                @php
                    $pendingCount = \App\Models\Order::where('status', 'pending')->count();
                @endphp
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-yellow-400 to-yellow-500 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-[#6B5437]">{{ $pendingCount }}</p>
                            <p class="text-sm text-[#A0826D]">Pending</p>
                        </div>
                    </div>
                </div>

                @php
                    $processingCount = \App\Models\Order::where('status', 'processing')->count();
                @endphp
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-blue-500 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-[#6B5437]">{{ $processingCount }}</p>
                            <p class="text-sm text-[#A0826D]">Processing</p>
                        </div>
                    </div>
                </div>

                @php
                    $unpaidCount = \App\Models\Order::where('payment_status', 'unpaid')->count();
                @endphp
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-red-400 to-red-500 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-[#6B5437]">{{ $unpaidCount }}</p>
                            <p class="text-sm text-[#A0826D]">Unpaid</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Tabs -->
            <div class="bg-white rounded-2xl shadow-md p-4 mb-6">
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('admin.orders') }}"
                       class="px-4 py-2 rounded-lg font-medium transition {{ !request('status') && !request('payment') ? 'bg-[#8B6F47] text-white' : 'bg-[#F5EDE0] text-[#6B5437] hover:bg-[#E8DCC8]' }}">
                        All Orders
                    </a>
                    <a href="{{ route('admin.orders', ['status' => 'pending']) }}"
                       class="px-4 py-2 rounded-lg font-medium transition {{ request('status') === 'pending' ? 'bg-yellow-500 text-white' : 'bg-[#F5EDE0] text-[#6B5437] hover:bg-[#E8DCC8]' }}">
                        Pending
                    </a>
                    <a href="{{ route('admin.orders', ['status' => 'processing']) }}"
                       class="px-4 py-2 rounded-lg font-medium transition {{ request('status') === 'processing' ? 'bg-blue-500 text-white' : 'bg-[#F5EDE0] text-[#6B5437] hover:bg-[#E8DCC8]' }}">
                        Processing
                    </a>
                    <a href="{{ route('admin.orders', ['status' => 'completed']) }}"
                       class="px-4 py-2 rounded-lg font-medium transition {{ request('status') === 'completed' ? 'bg-green-500 text-white' : 'bg-[#F5EDE0] text-[#6B5437] hover:bg-[#E8DCC8]' }}">
                        Completed
                    </a>
                    <span class="border-r border-[#E8DCC8]"></span>
                    <a href="{{ route('admin.orders', ['payment' => 'unpaid']) }}"
                       class="px-4 py-2 rounded-lg font-medium transition {{ request('payment') === 'unpaid' ? 'bg-red-500 text-white' : 'bg-[#F5EDE0] text-[#6B5437] hover:bg-[#E8DCC8]' }}">
                        Unpaid
                    </a>
                    <a href="{{ route('admin.orders', ['payment' => 'paid']) }}"
                       class="px-4 py-2 rounded-lg font-medium transition {{ request('payment') === 'paid' ? 'bg-green-500 text-white' : 'bg-[#F5EDE0] text-[#6B5437] hover:bg-[#E8DCC8]' }}">
                        Paid
                    </a>
                </div>
            </div>

            <!-- Orders List -->
            @if($orders->isEmpty())
                <div class="bg-white rounded-2xl shadow-md p-12 text-center">
                    <div class="w-24 h-24 bg-[#E8DCC8] rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-[#A0826D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-[#6B5437] mb-2 font-display">No Orders Found</h3>
                    <p class="text-[#A0826D]">No orders match your filter criteria.</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($orders as $order)
                        <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-lg transition-shadow">
                            <!-- Order Header -->
                            <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between mb-4 pb-4 border-b border-[#E8DCC8]">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-2 flex-wrap">
                                        <h3 class="text-xl font-bold text-[#6B5437] font-display">{{ $order->order_number }}</h3>
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $order->status_color }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $order->payment_status_color }}">
                                            {{ ucfirst($order->payment_status) }}
                                        </span>
                                    </div>
                                    <div class="text-sm text-[#A0826D] space-y-1">
                                        <p>👤 {{ $order->customer_name }}</p>
                                        <p>📞 {{ $order->customer_phone }}</p>
                                        @if($order->customer_email)
                                            <p>📧 {{ $order->customer_email }}</p>
                                        @endif
                                        <p>📅 {{ $order->created_at->format('d M Y, H:i') }} • {{ $order->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <div class="mt-4 lg:mt-0 text-left lg:text-right">
                                    <p class="text-3xl font-bold text-[#8B6F47] font-display mb-1">
                                        Rp {{ number_format($order->total, 0, ',', '.') }}
                                    </p>
                                    <p class="text-sm text-[#A0826D]">{{ $order->items->count() }} items</p>
                                    <p class="text-xs text-[#A0826D] mt-1">Subtotal: Rp {{ number_format($order->subtotal, 0, ',', '.') }}</p>
                                    <p class="text-xs text-[#A0826D]">Tax (11%): Rp {{ number_format($order->tax, 0, ',', '.') }}</p>
                                </div>
                            </div>

                            <!-- Order Items -->
                            <div class="mb-4">
                                <h4 class="font-semibold text-[#6B5437] mb-3">Order Items:</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    @foreach($order->items as $item)
                                        <div class="flex items-center space-x-3 bg-[#FFF8F0] p-3 rounded-xl">
                                            <div class="w-12 h-12 bg-gradient-to-br from-[#F5EDE0] to-[#E8DCC8] rounded-lg overflow-hidden flex-shrink-0">
                                                @if($item->product && $item->product->image)
                                                    <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover">
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center">
                                                        <svg class="w-6 h-6 text-[#A0826D]" fill="currentColor" viewBox="0 0 24 24">
                                                            <path d="M2,21H20V19H2M20,8H18V5H20M20,3H4V13A4,4 0 0,0 8,17H14A4,4 0 0,0 18,13V10H20A2,2 0 0,0 22,8V5C22,3.89 21.1,3 20,3Z"/>
                                                        </svg>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="flex-1">
                                                <p class="font-semibold text-[#6B5437] text-sm">{{ $item->product_name }}</p>
                                                <p class="text-xs text-[#A0826D]">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                            </div>
                                            <p class="font-bold text-[#8B6F47] text-sm">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            @if($order->notes)
                                <div class="mb-4 bg-blue-50 border border-blue-200 rounded-xl p-3">
                                    <p class="text-xs text-blue-800 font-semibold mb-1">📝 Order Notes:</p>
                                    <p class="text-sm text-blue-900">{{ $order->notes }}</p>
                                </div>
                            @endif

<!-- Admin Action Buttons -->
<div class="bg-gradient-to-r from-[#FFF8F0] to-[#F5EDE0] rounded-xl p-4 mt-4">
    <h4 class="font-semibold text-[#6B5437] mb-3 flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
        </svg>
        Admin Actions
    </h4>

    <!-- Quick Action Buttons -->
    <div class="flex flex-wrap gap-2">
        @if($order->status === 'pending')
            <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="status" value="processing">
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition text-sm font-medium shadow-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    Start Processing
                </button>
            </form>
        @endif

        @if($order->payment_status === 'unpaid')
            <form action="{{ route('admin.orders.updatePayment', $order->id) }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="payment_status" value="paid">
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition text-sm font-medium shadow-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Mark as Paid
                </button>
            </form>
        @endif

        @if($order->status === 'processing' && $order->payment_status === 'paid')
            <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="status" value="completed">
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-emerald-500 text-white rounded-lg hover:bg-emerald-600 transition text-sm font-medium shadow-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Complete Order
                </button>
            </form>
        @endif

        @if(in_array($order->status, ['pending', 'processing']))
            <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to cancel this order?')">
                @csrf
                <input type="hidden" name="status" value="cancelled">
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition text-sm font-medium shadow-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Cancel Order
                </button>
            </form>
        @endif

        @if($order->payment_status === 'paid' && $order->status === 'cancelled')
            <form action="{{ route('admin.orders.updatePayment', $order->id) }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="payment_status" value="refunded">
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-purple-500 text-white rounded-lg hover:bg-purple-600 transition text-sm font-medium shadow-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                    </svg>
                    Refund Payment
                </button>
            </form>
        @endif
    </div>
</div>

                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $orders->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
