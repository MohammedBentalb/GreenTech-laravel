<x-layout>
  <div class="max-w-7xl mx-auto py-12 px-6 sm:px-8 lg:px-12">
    <!-- Breadcrumb -->
    <nav class="flex mb-8 text-sm text-slate-500" aria-label="Breadcrumb">
      <ol class="inline-flex items-center space-x-2">
        <li>
          <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Home</a>
        </li>
        <li><i class="fas fa-chevron-right text-xs text-gray-300"></i></li>
        <li>
          <a href="{{ route('products') }}" class="hover:text-primary transition-colors">Products</a>
        </li>
        <li><i class="fas fa-chevron-right text-xs text-gray-300"></i></li>
        <li class="font-medium text-slate-800 truncate" aria-current="page">{{ $product->name }}</li>
      </ol>
    </nav>

    <div class="lg:grid lg:grid-cols-2 lg:gap-16 items-start">
      <!-- Product Image Section -->
      <div class="relative bg-white rounded-3xl overflow-hidden shadow-lg border border-gray-100 group">
        <div class="aspect-square w-full overflow-hidden bg-gray-50">
            <img src="{{ $product->image ?? 'https://plus.unsplash.com/premium_photo-1680286739871-01142bc609df?q=80&w=1170&auto=format&fit=crop' }}" 
                 alt="{{ $product->name }}" 
                 class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
        </div>
        
        <!-- Floating Badge -->
        <div class="absolute top-6 left-6">
            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider bg-white/90 backdrop-blur-sm text-primary shadow-sm border border-white/50">
                {{ $product->category->name }}
            </span>
        </div>
      </div>

      <!-- Product Info Section -->
      <div class="mt-10 lg:mt-0 lg:pl-4">
        <div class="mb-8">
            <h1 class="text-4xl sm:text-5xl font-serif font-bold text-slate-900 tracking-tight mb-4 leading-tight">
                {{ $product->name }}
            </h1>
            <div class="flex items-center gap-4 mb-6">
                <span class="text-3xl font-bold text-primary">${{ $product->price }}</span>
                @if($product->stock > 0)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-green-50 text-green-700 border border-green-100">
                        <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                        In Stock ({{ $product->stock }})
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-100">
                        <span class="w-2 h-2 rounded-full bg-red-500"></span>
                        Out of Stock
                    </span>
                @endif
            </div>

            <div class="prose prose-slate prose-lg text-slate-600 mb-8 leading-relaxed">
                <p>{{ $product->description }}</p>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex flex-col sm:flex-row gap-3 pt-6 border-t border-gray-100">
            <button class="flex-1 bg-primary hover:bg-primary-light text-white text-sm font-semibold uppercase tracking-wide py-3 px-6 rounded-xl shadow-md shadow-primary/20 hover:shadow-lg hover:shadow-primary/30 transform transition-all active:scale-[0.98] flex items-center justify-center gap-2">
                <i class="fas fa-shopping-cart text-xs"></i>
                Add to Cart
            </button>
            
            @auth
            <form method="POST" action="{{ route('favorite.toggle', $product->id) }}" class="flex-shrink-0">
                @csrf
                @method('PUT')
                <button type="submit" class="w-full sm:w-auto bg-white border border-slate-200 hover:border-red-200 text-slate-400 hover:text-red-500 font-medium py-3 px-5 rounded-xl transition-all active:scale-[0.98] flex items-center justify-center gap-2 group {{ Auth::user()->hasFavoritedProduct($product->id) ? 'border-red-100 bg-red-50 text-red-500' : '' }}">
                    <i class="{{ Auth::user()->hasFavoritedProduct($product->id) ? 'fas' : 'far' }} fa-heart text-lg group-hover:scale-110 transition-transform"></i>
                </button>
            </form>
            @else
            <a href="{{ route('auth.login') }}" class="flex-shrink-0 w-full sm:w-auto bg-white border border-slate-200 hover:border-slate-300 text-slate-400 hover:text-slate-600 font-medium py-3 px-5 rounded-xl transition-all active:scale-[0.98] flex items-center justify-center gap-2">
                <i class="far fa-heart text-lg"></i>
            </a>
            @endauth
        </div>

        <!-- Additional Info / Features -->
        <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="flex items-start gap-4 p-4 rounded-2xl bg-slate-50">
                <div class="p-3 rounded-xl bg-white text-primary shadow-sm">
                    <i class="fas fa-truck text-lg"></i>
                </div>
                <div>
                    <h4 class="font-bold text-slate-900">Fast Delivery</h4>
                    <p class="text-sm text-slate-500">Ships within 24 hours</p>
                </div>
            </div>
            <div class="flex items-start gap-4 p-4 rounded-2xl bg-slate-50">
                <div class="p-3 rounded-xl bg-white text-primary shadow-sm">
                    <i class="fas fa-shield-alt text-lg"></i>
                </div>
                <div>
                    <h4 class="font-bold text-slate-900">Quality Guarantee</h4>
                    <p class="text-sm text-slate-500">30-day return policy</p>
                </div>
            </div>
        </div>
      </div>
    </div>
  </div>
</x-layout>
