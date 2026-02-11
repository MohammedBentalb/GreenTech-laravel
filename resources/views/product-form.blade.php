<x-dashboard-layout>
    @vite(['resources/js/product-validation.js'])

    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-serif font-bold text-slate-800">
                {{ isset($product) ? 'Edit Product' : 'Create New Product' }}
            </h1>
            <p class="text-slate-500 mt-1">
                {{ isset($product) ? 'Update the details of your existing product.' : 'Fill in the details to add a new product to your inventory.' }}
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
            <!-- Form Header Decoration -->
            <div class="h-2 bg-gradient-to-r from-emerald-500 to-teal-400"></div>

            <form 
                id="product-form"
                action="{{ isset($product) ? route('products.update', $product) : route('products.store') }}" 
                method="POST" 
                enctype="multipart/form-data" 
                class="p-8 space-y-8"
            >
                @csrf
                @if(isset($product))
                    @method('PUT')
                @endif

                <!-- Image Upload Section -->
                <div class="flex flex-col md:flex-row gap-8 items-start">
                    <div class="w-full md:w-1/3">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Product Image</label>
                        <div class="relative w-full aspect-square bg-gray-50 rounded-xl border-2 border-dashed border-gray-300 hover:border-emerald-500 transition-colors group cursor-pointer overflow-hidden">
                            <input type="file" name="image" id="image" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" accept="image/*">
                            
                            <!-- Placeholder -->
                            <div id="image-placeholder" class="absolute inset-0 flex flex-col items-center justify-center text-gray-400 group-hover:text-emerald-500 transition-colors {{ isset($product) && $product->image ? 'hidden' : '' }}">
                                <i class="fas fa-cloud-upload-alt text-4xl mb-2"></i>
                                <span class="text-xs font-medium uppercase tracking-wider">Upload Image</span>
                            </div>

                            <!-- Preview -->
                            <img 
                                id="image-preview" 
                                src="{{ isset($product) && $product->image ? asset("storage/uploads/products/$product->image") : '' }}" 
                                alt="Preview" 
                                class="absolute inset-0 w-full h-full object-cover {{ isset($product) && $product->image ? '' : 'hidden' }}"
                            >
                        </div>
                        <p class="text-red-500 text-xs mt-2 hidden error-message"></p>
                        @error('image')
                            <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="w-full md:w-2/3 space-y-6">
                        <!-- Product Name -->
                        <div>
                            <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Product Name</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                    <i class="fas fa-tag text-sm"></i>
                                </span>
                                <input 
                                    type="text" 
                                    name="name" 
                                    id="name" 
                                    value="{{ old('name', $product->name ?? '') }}"
                                    class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all text-sm"
                                    placeholder="e.g. Eco-friendly Water Bottle"
                                >
                            </div>
                            <p class="text-red-500 text-xs mt-1 hidden error-message"></p>
                            @error('name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Category & Price Row -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Category -->
                            <div>
                                <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-1">Category</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                        <i class="fas fa-list text-sm"></i>
                                    </span>
                                    <select 
                                        name="category_id" 
                                        id="category_id" 
                                        class="w-full pl-10 pr-8 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all text-sm appearance-none"
                                    >
                                        <option value="" disabled {{ !isset($product) ? 'selected' : '' }}>Select Category</option>
                                        @foreach(\App\Models\Category::all() as $category)
                                            <option value="{{ $category->id }}" {{ (old('category_id', $product->category_id ?? '') == $category->id) ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <span class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                                        <i class="fas fa-chevron-down text-xs"></i>
                                    </span>
                                </div>
                                <p class="text-red-500 text-xs mt-1 hidden error-message"></p>
                                @error('category_id')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Price -->
                            <div>
                                <label for="price" class="block text-sm font-semibold text-gray-700 mb-1">Price ($)</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                        <i class="fas fa-dollar-sign text-sm"></i>
                                    </span>
                                    <input 
                                        type="number" 
                                        step="0.01" 
                                        name="price" 
                                        id="price" 
                                        value="{{ old('price', $product->price ?? '') }}"
                                        class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all text-sm"
                                        placeholder="0.00"
                                    >
                                </div>
                                <p class="text-red-500 text-xs mt-1 hidden error-message"></p>
                                @error('price')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Stock -->
                        <div>
                            <label for="stock" class="block text-sm font-semibold text-gray-700 mb-1">Stock Quantity</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                    <i class="fas fa-boxes text-sm"></i>
                                </span>
                                <input 
                                    type="number" 
                                    name="stock" 
                                    id="stock" 
                                    value="{{ old('stock', $product->stock ?? '') }}"
                                    class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all text-sm"
                                    placeholder="Available quantity"
                                >
                            </div>
                            <p class="text-red-500 text-xs mt-1 hidden error-message"></p>
                            @error('stock')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-700 mb-1">Description</label>
                    <div class="relative">
                        <textarea 
                            name="description" 
                            id="description" 
                            rows="4" 
                            class="w-full p-4 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all text-sm resize-none"
                            placeholder="Describe your product in detail..."
                        >{{ old('description', $product->description ?? '') }}</textarea>
                    </div>
                    <p class="text-red-500 text-xs mt-1 hidden error-message"></p>
                    @error('description')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-100">
                    <a href="{{ route('dashboard.products') }}" class="px-6 py-2.5 rounded-lg text-sm font-semibold text-gray-600 hover:text-gray-800 hover:bg-gray-100 transition-all">
                        Cancel
                    </a>
                    <button type="submit" class="px-8 py-2.5 rounded-lg text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 shadow-lg shadow-emerald-200 hover:shadow-xl hover:-translate-y-0.5 transition-all flex items-center gap-2">
                        <i class="fas {{ isset($product) ? 'fa-save' : 'fa-plus' }}"></i>
                        {{ isset($product) ? 'Update Product' : 'Create Product' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-dashboard-layout>
