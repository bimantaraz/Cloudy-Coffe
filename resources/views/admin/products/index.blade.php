<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-2xl text-[#6B5437] leading-tight font-display">
                    Product Management
                </h2>
                <p class="text-sm text-[#A0826D] mt-1">Manage coffee products</p>
            </div>
            <a href="{{ route('admin.products.create') }}" class="px-4 py-2 bg-[#8B6F47] text-white rounded-lg hover:bg-[#6B5437] transition font-medium text-sm">
                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Add New Product
            </a>
        </div>
    </x-slot>

    <div class="py-8 bg-[#FFF8F0]">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl">
                {{ session('success') }}
            </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($products as $product)
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition">
                    <div class="relative h-48 bg-[#F5EDE0]">
                        @if($product->image)
                            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-6xl">☕</div>
                        @endif
                        @if($product->is_featured)
                        <span class="absolute top-4 right-4 px-3 py-1 bg-[#8B6F47] text-white rounded-full text-xs font-medium">
                            Featured
                        </span>
                        @endif
                    </div>
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-[#6B5437] mb-2">{{ $product->name }}</h3>
                        <p class="text-sm text-[#A0826D] mb-3 line-clamp-2">{{ $product->description }}</p>
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-2xl font-bold text-[#8B6F47]">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            <span class="px-2 py-1 {{ $product->is_available ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }} rounded-lg text-xs font-medium">
                                {{ $product->is_available ? 'Available' : 'Unavailable' }}
                            </span>
                        </div>
                        <div class="text-sm text-[#A0826D] mb-4">
                            Stock: {{ $product->stock }} | Category: {{ ucfirst($product->category) }}
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.products.edit', $product) }}" class="flex-1 py-2 bg-[#F5EDE0] text-[#8B6F47] rounded-lg hover:bg-[#E8DCC8] transition text-center text-sm font-medium">
                                Edit
                            </a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="flex-1" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition text-sm font-medium">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-3 text-center py-12">
                    <p class="text-[#A0826D] mb-4">No products yet</p>
                    <a href="{{ route('admin.products.create') }}" class="inline-block px-6 py-3 bg-[#8B6F47] text-white rounded-lg hover:bg-[#6B5437] transition">
                        Add Your First Product
                    </a>
                </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $products->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
