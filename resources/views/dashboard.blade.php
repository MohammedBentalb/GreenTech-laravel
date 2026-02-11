<x-dashboard-layout>
    <div class="max-w-6xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-8">
            <div>
                <h1 class="text-3xl font-serif font-bold text-slate-800">Product Dashboard</h1>
                <p class="text-slate-500 mt-1">Manage your inventory and products</p>
            </div>
            
            <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                <form action="{{ route('dashboard.products') }}" method="GET" class="relative flex-grow sm:w-64">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search inventory..." class="w-full bg-white border border-gray-200 pl-10 pr-4 py-2.5 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 shadow-sm transition-all">
                    <button type="submit" class="absolute inset-y-0 left-0 w-10 flex items-center justify-center text-gray-400 hover:text-primary transition-colors">
                        <i class="fas fa-search text-sm"></i>
                    </button>
                </form>
                <!-- Add Product Button (Placeholder for future feature) -->
                <a href="{{ route('products.create') }}" class="bg-primary hover:bg-primary-light text-white font-bold py-2.5 px-6 rounded-xl shadow-lg shadow-primary/20 hover:shadow-xl hover:shadow-primary/30 transition-all active:scale-95 flex items-center justify-center gap-2">
                    <i class="fas fa-plus"></i>
                    <span class="hidden sm:inline">Add Product</span>
                </a>
            </div>
        </div>

        <!-- Products Table -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100 text-xs uppercase tracking-wider text-slate-500 font-semibold">
                            <th class="p-4 pl-6">Product</th>
                            <th class="p-4">Category</th>
                            <th class="p-4">Price</th>
                            <th class="p-4">Stock</th>
                            <th class="p-4 text-center">Status</th>
                            <th class="p-4 pr-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($products as $product)
                        <tr class="hover:bg-gray-50/50 transition-colors group">
                            <td class="p-4 pl-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-lg overflow-hidden bg-gray-100 border border-gray-200 flex-shrink-0">
                                        <img src="{{ asset('storage/uploads/products/' . ($product->image ?: 'image.jpg')) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-800 text-sm group-hover:text-primary transition-colors">{{ $product->name }}</div>
                                        <div class="text-xs text-slate-400">ID: #{{ $product->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                    {{ $product->category->name ?? 'Uncategorized' }}
                                </span>
                            </td>
                            <td class="p-4">
                                <div class="font-bold text-slate-700">${{ $product->price }}</div>
                            </td>
                            <td class="p-4">
                                <div class="text-sm text-slate-600 font-medium">{{ $product->stock }} units</div>
                            </td>
                            <td class="p-4 text-center">
                                @if($product->stock > 0)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-green-50 text-green-700 border border-green-100">
                                        In Stock
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-red-50 text-red-700 border border-red-100">
                                        Out of Stock
                                    </span>
                                @endif
                            </td>
                            <td class="p-4 pr-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('product.show', $product) }}" class="p-2 text-slate-400 hover:text-primary hover:bg-green-50 rounded-lg transition-all" title="View Details">
                                        <i class="far fa-eye"></i>
                                    </a>
                                    <a href="{{ route('products.edit', $product) }}" class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all" title="Edit">
                                        <i class="far fa-edit"></i>
                                    </a>
                                    <form action="{{ route('product.destroy', $product) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-all" title="Delete">
                                            <i class="far fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-500">
                                <div class="flex flex-col items-center gap-3">
                                    <i class="fas fa-box-open text-4xl text-gray-300"></i>
                                    <p>No products found in your inventory.</p>
                                    <button class="text-primary font-bold hover:underline">Add your first product</button>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination (Placeholder) -->
            <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between">
                <span class="text-xs text-slate-400">Showing all {{ count($products) }} products</span>
                <div class="flex gap-2">
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center border border-gray-200 text-slate-500 hover:bg-gray-50 disabled:opacity-50" disabled>
                        <i class="fas fa-chevron-left text-xs"></i>
                    </button>
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center border border-gray-200 text-slate-500 hover:bg-gray-50 disabled:opacity-50" disabled>
                        <i class="fas fa-chevron-right text-xs"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>
