<x-layout>
  <div class="max-w-7xl mx-auto py-6 px-6">
    <!-- Clean Page Header -->
    <div class="flex flex-col gap-8 mb-12 border-b border-gray-100 pb-8">
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <h1 class="text-4xl font-serif font-bold text-slate-800 tracking-tight">
            Our <span class="text-primary italic">Collection</span>
          </h1>
        </div>
        
        <!-- Search and Filter Bar -->
        <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
          <div class="relative flex-grow sm:w-64 flex">
            <input type="text" placeholder="Search products..." class="w-full bg-white border border-gray-200 pl-11 pr-4 py-2.5 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 shadow-sm transition-all">
            <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm mt-2.5"></i>
          </div>
          <div class="relative">
            <select class="appearance-none bg-white border border-gray-200 px-5 py-2.5 rounded-xl font-medium text-slate-800 text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 shadow-sm cursor-pointer pr-10">
              <option>Featured Items</option>
              <option>Price: Low to High</option>
              <option>New Arrivals</option>
            </select>
            <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-[10px]"></i>
          </div>
        </div>
      </div>
    </div>

    <!-- Products Grid (Smaller more compact cards) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
      


      <!-- Product 1 -->
    @foreach ($products as $product)  
        <div class="group bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-md transition-all duration-300">
          <div class="relative overflow-hidden aspect-square">
              <img src={{$product->image ?? "https://plus.unsplash.com/premium_photo-1680286739871-01142bc609df?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"}} alt="Heirloom Seeds" class="product-image w-full h-full object-cover transition-transform duration-500">
              <span class="absolute top-3 left-3 glass-tag text-primary text-[9px] font-bold uppercase tracking-wider px-3 py-1 rounded-full z-10 border border-white/40 shadow-sm bg-white">{{ $product->category->name }}</span>
            </div>
            <div class="p-4">
                <div class="flex justify-between items-center mb-1">
                    <h3 class="text-base font-bold text-slate-800 group-hover:text-primary transition-colors font-serif truncate">{{ $product->name }}</h3>
                    <span class="text-primary font-bold text-sm">${{ $product->price}}</span>
                </div>
                <p class="text-slate-500 text-xs mb-4 line-clamp-1 leading-relaxed">{{ $product->name }}</p>
                <div class="flex items-center gap-2">
                    <button class="flex-grow bg-primary text-white font-bold py-2 px-4 rounded-lg hover:bg-primary-light transition-all shadow-sm btn-shadow active:scale-95 text-xs">
                        View Details
                    </button>
                    @auth    
                    <form method="POST" action="{{ route("favorite.toggle", $product->id)}}">
                      @csrf
                      @method('PUT')
                      <button class="heart-pop p-2 rounded-lg border border-gray-100 text-gray-300 hover:text-red-500 hover:border-red-100 transition-all bg-white {{ $user->hasFavoritedProduct($product->id) ? "border-red-50 bg-red-50" : "" }}">
                        <i class="far fa-heart text-sm  bg-white {{ $user->hasFavoritedProduct($product->id) ? "text-red-500 bg-red-50" : "" }}"></i>
                      </button>
                    </form>                   
                    @endauth
                </div>
            </div>
        </div>
    @endforeach

      {{-- <!-- Product 2 -->
      <div class="group bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-md transition-all duration-300">
        <div class="relative overflow-hidden aspect-square">
          <img src="https://images.unsplash.com/photo-1416870230247-d0e99df62146?auto=format&fit=crop&q=80&w=600" alt="Garden Trowel" class="product-image w-full h-full object-cover transition-transform duration-500">
          <span class="absolute top-3 left-3 glass-tag text-primary text-[9px] font-bold uppercase tracking-wider px-3 py-1 rounded-full z-10 border border-white/40 shadow-sm">Tools</span>
        </div>
        <div class="p-4">
          <div class="flex justify-between items-center mb-1">
            <h3 class="text-base font-bold text-slate-800 group-hover:text-primary transition-colors font-serif truncate">Bamboo Steel Trowel</h3>
            <span class="text-primary font-bold text-sm">$18</span>
          </div>
          <p class="text-slate-500 text-xs mb-4 line-clamp-1 leading-relaxed">Ergonomic carbon steel tool.</p>
          <div class="flex items-center gap-2">
            <button class="flex-grow bg-primary text-white font-bold py-2 px-4 rounded-lg hover:bg-primary-light transition-all shadow-sm btn-shadow active:scale-95 text-xs">
              View Details
            </button>
            <button class="heart-pop p-2 rounded-lg border border-gray-100 text-gray-300 hover:text-red-500 hover:border-red-100 transition-all bg-white" onclick="toggleHeart(this)">
              <i class="far fa-heart text-sm"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Product 3 -->
      <div class="group bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-md transition-all duration-300">
        <div class="relative overflow-hidden aspect-square">
          <img src="https://images.unsplash.com/photo-1466692476868-aef1dfb1e735?auto=format&fit=crop&q=80&w=600" alt="Watering Can" class="product-image w-full h-full object-cover transition-transform duration-500">
          <span class="absolute top-3 left-3 glass-tag text-primary text-[9px] font-bold uppercase tracking-wider px-3 py-1 rounded-full z-10 border border-white/40 shadow-sm">Irrigation</span>
        </div>
        <div class="p-4">
          <div class="flex justify-between items-center mb-1">
            <h3 class="text-base font-bold text-slate-800 group-hover:text-primary transition-colors font-serif truncate">Vintage Copper Can</h3>
            <span class="text-primary font-bold text-sm">$42</span>
          </div>
          <p class="text-slate-500 text-xs mb-4 line-clamp-1 leading-relaxed">Solid copper heritage design.</p>
          <div class="flex items-center gap-2">
            <button class="flex-grow bg-primary text-white font-bold py-2 px-4 rounded-lg hover:bg-primary-light transition-all shadow-sm btn-shadow active:scale-95 text-sm">
              View Details
            </button>
            <button class="heart-pop p-2 rounded-lg border border-gray-100 text-gray-300 hover:text-red-500 hover:border-red-100 transition-all bg-white" onclick="toggleHeart(this)">
              <i class="far fa-heart text-sm"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Product 4 -->
      <div class="group bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-md transition-all duration-300">
        <div class="relative overflow-hidden aspect-square">
          <img src="https://images.unsplash.com/photo-1615811361523-6bd03d7748e7?auto=format&fit=crop&q=80&w=600" alt="Fertilizer" class="product-image w-full h-full object-cover transition-transform duration-500">
          <span class="absolute top-3 left-3 glass-tag text-primary text-[9px] font-bold uppercase tracking-wider px-3 py-1 rounded-full z-10 border border-white/40 shadow-sm">Nutrients</span>
        </div>
        <div class="p-4">
          <div class="flex justify-between items-center mb-1">
            <h3 class="text-base font-bold text-slate-800 group-hover:text-primary transition-colors font-serif truncate">Sea-Kelp Nutrient</h3>
            <span class="text-primary font-bold text-sm">$19</span>
          </div>
          <p class="text-slate-500 text-xs mb-4 line-clamp-1 leading-relaxed">Liquid organic extract for roots.</p>
          <div class="flex items-center gap-2">
            <button class="flex-grow bg-primary text-white font-bold py-2 px-4 rounded-lg hover:bg-primary-light transition-all shadow-sm btn-shadow active:scale-95 text-sm">
              View Details
            </button>
            <button class="heart-pop p-2 rounded-lg border border-gray-100 text-gray-300 hover:text-red-500 hover:border-red-100 transition-all bg-white" onclick="toggleHeart(this)">
              <i class="far fa-heart text-sm"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Product 5 -->
      <div class="group bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-md transition-all duration-300">
        <div class="relative overflow-hidden aspect-square">
          <img src="https://images.unsplash.com/photo-1599388147713-17730e998772?auto=format&fit=crop&q=80&w=600" alt="Soil" class="product-image w-full h-full object-cover transition-transform duration-500">
          <span class="absolute top-3 left-3 glass-tag text-primary text-[9px] font-bold uppercase tracking-wider px-3 py-1 rounded-full z-10 border border-white/40 shadow-sm">Soil Care</span>
        </div>
        <div class="p-4">
          <div class="flex justify-between items-center mb-1">
            <h3 class="text-base font-bold text-slate-800 group-hover:text-primary transition-colors font-serif truncate">Potting Gold Mix</h3>
            <span class="text-primary font-bold text-sm">$32</span>
          </div>
          <p class="text-slate-500 text-xs mb-4 line-clamp-1 leading-relaxed">Micro-enriched container soil.</p>
          <div class="flex items-center gap-2">
            <button class="flex-grow bg-primary text-white font-bold py-2 px-4 rounded-lg hover:bg-primary-light transition-all shadow-sm btn-shadow active:scale-95 text-sm">
              View Details
            </button>
            <button class="heart-pop p-2 rounded-lg border border-gray-100 text-gray-300 hover:text-red-500 hover:border-red-100 transition-all bg-white" onclick="toggleHeart(this)">
              <i class="far fa-heart text-sm"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Product 6 -->
      <div class="group bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-md transition-all duration-300">
        <div class="relative overflow-hidden aspect-square">
          <img src="https://images.unsplash.com/photo-1594498257602-0175c0f33990?auto=format&fit=crop&q=80&w=600" alt="Gloves" class="product-image w-full h-full object-cover transition-transform duration-500">
          <span class="absolute top-3 left-3 glass-tag text-primary text-[9px] font-bold uppercase tracking-wider px-3 py-1 rounded-full z-10 border border-white/40 shadow-sm">Apparel</span>
        </div>
        <div class="p-4">
          <div class="flex justify-between items-center mb-1">
            <h3 class="text-base font-bold text-slate-800 group-hover:text-primary transition-colors font-serif truncate">Leather Garden Gloves</h3>
            <span class="text-primary font-bold text-sm">$15</span>
          </div>
          <p class="text-slate-500 text-xs mb-4 line-clamp-1 leading-relaxed">Reinforced thorn-proof leather.</p>
          <div class="flex items-center gap-2">
            <button class="flex-grow bg-primary text-white font-bold py-2 px-4 rounded-lg hover:bg-primary-light transition-all shadow-sm btn-shadow active:scale-95 text-sm">
              View Details
            </button>
            <button class="heart-pop p-2 rounded-lg border border-gray-100 text-gray-300 hover:text-red-500 hover:border-red-100 transition-all bg-white" onclick="toggleHeart(this)">
              <i class="far fa-heart text-sm"></i>
            </button>
          </div>
        </div>
      </div> --}}

    </div>

    <!-- Bottom Pagination (More compact) -->
    <div class="mt-16 text-center">
      <p class="text-slate-400 mb-4 text-xs">Viewing 6 of 48 total products</p>
      <button class="px-8 py-3 border border-primary/30 text-primary font-bold rounded-xl hover:bg-primary hover:text-white transition-all text-sm">
        Load More Supplies
      </button>
    </div>
  </div>

  <script>
    function toggleHeart(btn) {
      const icon = btn.querySelector('i');
      icon.classList.toggle('far');
      icon.classList.toggle('fas');
      icon.classList.toggle('text-red-500');
      
      if (icon.classList.contains('fas')) {
        btn.classList.add('border-red-50', 'bg-red-50');
      } else {
        btn.classList.remove('border-red-50', 'bg-red-50');
      }
    }
    </script>
</x-layout>