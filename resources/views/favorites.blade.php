<x-layout>
  <div class="max-w-7xl mx-auto py-6 px-6">
    <!-- Clean Page Header -->
    <div class="flex flex-col gap-8 mb-12 border-b border-gray-100 pb-8">
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <h1 class="text-4xl font-serif font-bold text-slate-800 tracking-tight">
            Your <span class="text-primary italic">Favorites</span>
          </h1>
          <p class="text-slate-500 mt-2">Saved items that you love</p>
        </div>
      </div>
    </div>

    @if($products->isEmpty())
        <div class="text-center py-20">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-50 mb-4">
                <i class="far fa-heart text-2xl text-gray-300"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-800 mb-2">No favorites yet</h3>
            <p class="text-slate-500 mb-6">Start exploring our collection and save items you love.</p>
            <a href="{{ route('products') }}" class="inline-flex items-center justify-center px-6 py-3 bg-primary text-white font-bold rounded-xl hover:bg-primary-light transition-all">
                Browse Products
            </a>
        </div>
    @else
        <!-- Products Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
          @foreach ($products as $product)  
              <div class="group bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-md transition-all duration-300">
                <div class="relative overflow-hidden aspect-square">
                    <img src="{{$product->image ?? 'https://plus.unsplash.com/premium_photo-1680286739871-01142bc609df?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D'}}" alt="{{ $product->name }}" class="product-image w-full h-full object-cover transition-transform duration-500">
                    <span class="absolute top-3 left-3 glass-tag text-primary text-[9px] font-bold uppercase tracking-wider px-3 py-1 rounded-full z-10 border border-white/40 shadow-sm bg-white">{{ $product->category->name ?? 'Product' }}</span>
                  </div>
                  <div class="p-4">
                      <div class="flex justify-between items-center mb-1">
                          <h3 class="text-base font-bold text-slate-800 group-hover:text-primary transition-colors font-serif truncate">{{ $product->name }}</h3>
                          <span class="text-primary font-bold text-sm">${{ $product->price}}</span>
                      </div>
                      <p class="text-slate-500 text-xs mb-4 line-clamp-1 leading-relaxed">{{ $product->description }}</p>
                      <div class="flex items-center gap-2">
                          <a href="{{ route('product.show', $product) }}" class="flex-grow text-center bg-primary text-white font-bold py-2 px-4 rounded-lg hover:bg-primary-light transition-all shadow-sm btn-shadow active:scale-95 text-xs">
                              View Details
                          </a>
                          <form method="POST" action="{{ route('favorite.toggle', $product->id)}}">
                            @csrf
                            @method('PUT')
                            <!-- Since this is the favorites page, we know it's favorited. So we show the filled heart. -->
                            <button class="heart-pop p-2 rounded-lg border border-red-50 bg-red-50 text-red-500 hover:text-red-600 hover:border-red-100 transition-all transition-colors" title="Remove from favorites">
                              <i class="fas fa-heart text-sm"></i>
                            </button>
                          </form>                   
                      </div>
                  </div>
              </div>
          @endforeach
        </div>
        
        <div class="mt-16 text-center">
            <p class="text-slate-400 mb-4 text-xs">Showing all {{ count($products) }} favorites</p>
        </div>
    @endif
  </div>
</x-layout>
