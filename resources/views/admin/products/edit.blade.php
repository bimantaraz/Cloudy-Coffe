<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-[#6B5437] leading-tight font-display">
            Edit Product
        </h2>
        <p class="text-sm text-[#A0826D] mt-1">Update product information</p>
    </x-slot>

    <div class="py-8 bg-[#FFF8F0]">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white rounded-2xl shadow-lg p-6">
                <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Product Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-[#6B5437] mb-2">Product Name *</label>
                        <input type="text" name="name" id="name" required
                            class="w-full px-4 py-3 border border-[#E8DCC8] rounded-xl focus:ring-2 focus:ring-[#8B6F47] focus:border-transparent"
                            value="{{ old('name', $product->name) }}">
                        @error('name')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-[#6B5437] mb-2">Description</label>
                        <textarea name="description" id="description" rows="4"
                            class="w-full px-4 py-3 border border-[#E8DCC8] rounded-xl focus:ring-2 focus:ring-[#8B6F47] focus:border-transparent">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Price & Stock -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="price" class="block text-sm font-medium text-[#6B5437] mb-2">Price (Rp) *</label>
                            <input type="number" name="price" id="price" step="0.01" required
                                class="w-full px-4 py-3 border border-[#E8DCC8] rounded-xl focus:ring-2 focus:ring-[#8B6F47] focus:border-transparent"
                                value="{{ old('price', $product->price) }}">
                            @error('price')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="stock" class="block text-sm font-medium text-[#6B5437] mb-2">Stock *</label>
                            <input type="number" name="stock" id="stock" required
                                class="w-full px-4 py-3 border border-[#E8DCC8] rounded-xl focus:ring-2 focus:ring-[#8B6F47] focus:border-transparent"
                                value="{{ old('stock', $product->stock) }}">
                            @error('stock')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Category -->
                    <div>
                        <label for="category" class="block text-sm font-medium text-[#6B5437] mb-2">Category *</label>
                        <select name="category" id="category" required
                            class="w-full px-4 py-3 border border-[#E8DCC8] rounded-xl focus:ring-2 focus:ring-[#8B6F47] focus:border-transparent">
                            <option value="coffee" {{ $product->category == 'coffee' ? 'selected' : '' }}>Coffee</option>
                            <option value="non-coffee" {{ $product->category == 'non-coffee' ? 'selected' : '' }}>Non-Coffee</option>
                            <option value="food" {{ $product->category == 'food' ? 'selected' : '' }}>Food</option>
                            <option value="snack" {{ $product->category == 'snack' ? 'selected' : '' }}>Snack</option>
                        </select>
                        @error('category')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Current Image -->
                    @if($product->image)
                    <div>
                        <label class="block text-sm font-medium text-[#6B5437] mb-2">Current Image</label>
                        <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-48 h-48 object-cover rounded-xl">
                    </div>
                    @endif

                    <!-- Image Upload -->
                    <div>
                        <label for="image" class="block text-sm font-medium text-[#6B5437] mb-2">Change Image (optional)</label>
                        <input type="file" name="image" id="image" accept="image/*"
                            class="w-full px-4 py-3 border border-[#E8DCC8] rounded-xl focus:ring-2 focus:ring-[#8B6F47] focus:border-transparent"
                            onchange="previewImage(event)">
                        @error('image')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        <div id="imagePreview" class="mt-4 hidden">
                            <img src="" alt="Preview" class="w-48 h-48 object-cover rounded-xl">
                        </div>
                    </div>

                    <!-- Checkboxes -->
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <input type="checkbox" name="is_available" id="is_available" value="1" {{ $product->is_available ? 'checked' : '' }}
                                class="w-4 h-4 text-[#8B6F47] border-[#E8DCC8] rounded focus:ring-[#8B6F47]">
                            <label for="is_available" class="ml-2 text-sm text-[#6B5437]">Available for sale</label>
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" name="is_featured" id="is_featured" value="1" {{ $product->is_featured ? 'checked' : '' }}
                                class="w-4 h-4 text-[#8B6F47] border-[#E8DCC8] rounded focus:ring-[#8B6F47]">
                            <label for="is_featured" class="ml-2 text-sm text-[#6B5437]">Featured product</label>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4 pt-4">
                        <button type="submit"
                            class="flex-1 px-6 py-3 bg-[#8B6F47] text-white rounded-xl hover:bg-[#6B5437] transition font-medium">
                            Update Product
                        </button>
                        <a href="{{ route('admin.products.index') }}"
                            class="flex-1 px-6 py-3 bg-[#F5EDE0] text-[#8B6F47] rounded-xl hover:bg-[#E8DCC8] transition font-medium text-center">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <script>
        function previewImage(event) {
            const preview = document.getElementById('imagePreview');
            const img = preview.querySelector('img');

            if (event.target.files && event.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    img.src = e.target.result;
                    preview.classList.remove('hidden');
                }
                reader.readAsDataURL(event.target.files[0]);
            }
        }
    </script>
</x-app-layout>
