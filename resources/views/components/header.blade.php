@auth
    @php
        $user = Auth::user();
        $owner = $user->roles()->whereIn('name', ["ROLE_ADMIN", "ROLE_MODIRATOR"])->exists();
    @endphp
@endauth

<header class="bg-white/95 backdrop-blur-md border-b border-gray-100 sticky top-0 z-50 py-4">
    <div class="max-w-7xl mx-auto px-6">
      <div class="flex justify-between items-center">
        <a href="{{ route('home') }}" class="font-serif text-2xl font-bold text-primary flex items-center gap-2 no-underline">
          <i class="fas fa-seedling text-xl"></i>
          GreenTech <span class="text-slate-800 font-sans font-light">Garden</span>
        </a>
        
        <!-- Desktop Navigation -->
        <nav class="hidden md:flex gap-8 items-center">
          <a href="{{ route('home') }}" class="text-slate-800 no-underline font-medium text-[0.95rem] hover:text-primary transition-colors">Accueil</a>
          <a href="{{route('products') }}" class="text-slate-800 no-underline font-medium text-[0.95rem] hover:text-primary transition-colors">Products</a>
          @auth
          <a href="{{ route('favorite.list') }}" class="text-slate-800 no-underline font-medium text-[0.95rem] hover:text-primary transition-colors">Favorites</a>
          @endauth
          
          <a href="#" id="desktopDashboardLink" class="hidden text-slate-800 no-underline font-medium text-[0.95rem] hover:text-primary transition-colors">My Garden</a>

          <div class="flex items-center gap-4">
            <!-- Guest State Buttons -->
            @guest
            <div id="guestButtons" class="flex gap-4">
                <a href="{{ route('login') }}"  class="inline-flex items-center gap-2 px-7 py-2 rounded-xl font-semibold text-[0.95rem] border border-primary bg-primary text-white hover:bg-white hover:text-primary transition-all shadow-sm">
                    Sign In
                </a>    
                <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-7 py-2 rounded-xl font-semibold text-[0.95rem] border text-primary border-primary hover:bg-primary hover:text-white transition-all">
                    Sign Up
                </a>    
            </div>
            @endguest

            <!-- Auth State Dropdown -->
        @auth
            <div id="authDropdown" class="relative">
                <button class="inline-flex items-center gap-2 px-6 py-3 rounded-lg font-semibold text-[0.95rem] bg-primary text-white hover:bg-primary-light transition-all shadow-md">
                    <i class="fas fa-user-circle text-lg"></i>
                    Private Space
                    <i class="fas fa-chevron-down text-xs ml-1"></i>
                </button>
                <div id="desktopDropdownMenu" class="hidden absolute right-0 mt-2 w-52 bg-white rounded-xl shadow-xl border border-gray-100 overflow-hidden py-1 dropdown-animate">
                    <a href="#" class="flex items-center gap-3 px-4 py-3 text-slate-800 hover:bg-gray-50 transition-colors no-underline">
                        <i class="fas fa-leaf text-primary text-sm"></i>
                        <span class="text-sm font-medium">My Orders</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-3 text-slate-800 hover:bg-gray-50 transition-colors no-underline">
                        <i class="fas fa-calendar-alt text-primary text-sm"></i>
                        <span class="text-sm font-medium">Planting Schedule</span>
                    </a>
                    <form method="POST" action="{{ route('auth.logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-slate-800 hover:bg-gray-50 transition-colors no-underline border-t border-gray-100">
                            <i class="fas fa-sign-out-alt text-red-500 text-sm"></i>
                            <span class="text-sm font-medium">Déconnexion</span>
                        </button>
                    </form>
                </div>
            </div>
        @endauth
          </div>
        </nav>

        <!-- Mobile Menu Button -->
        <button class="md:hidden text-slate-800 text-2xl p-2">
          <i id="mobileMenuIcon" class="fas fa-bars"></i>
        </button>
      </div>

      <!-- Mobile Navigation -->
      <nav id="mobileMenu" class="hidden md:hidden mt-4 pb-4 border-t border-gray-200 pt-4 dropdown-animate">
        <div class="flex flex-col gap-4">
          <a href="#" class="text-slate-800 no-underline font-medium hover:text-primary transition-colors px-2 py-1">Accueil</a>
          <a href="{{ route('products') }}" class="text-slate-800 no-underline font-medium hover:text-primary transition-colors px-2 py-1">Shop Products</a>
          
          @auth
          <a href="{{ route('favorite.list') }}" class="text-slate-800 no-underline font-medium hover:text-primary transition-colors px-2 py-1">Favorites</a>
          @endauth
          
          <a href="#" id="mobileDashboardLink" class="hidden text-slate-800 no-underline font-medium hover:text-primary transition-colors px-2 py-1">My Garden</a>
          
          @guest
            <div id="mobileGuestActions" class="flex flex-col gap-3 pt-2">
              <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 px-7 py-3 rounded-xl font-semibold text-[0.95rem] border border-primary bg-primary text-white hover:bg-white hover:text-primary transition-all">
                  Sign In
                </a>    
                <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 px-7 py-3 rounded-xl font-semibold text-[0.95rem] border text-primary border-primary hover:bg-primary hover:text-white transition-all">
                    Sign Up
                </a>   
            </div>
            @endguest

            @auth
            <div id="mobileAuthActions" class=" border-t border-gray-200 pt-4 mt-2">
                <button class="w-full inline-flex items-center justify-between gap-2 px-6 py-3 rounded-lg font-semibold text-[0.95rem] bg-primary text-white hover:bg-primary-light transition-all">
                    <span class="flex items-center gap-2">
                        <i class="fas fa-user-circle text-sm"></i>
                        Private Space
                    </span>
                    <i class="fas fa-chevron-down text-xs"></i>
                </button>
                <div id="mobileDropdown" class="hidden mt-2 bg-gray-50 rounded-lg overflow-hidden border border-gray-200">
                    <a href="#" class="flex items-center gap-3 px-4 py-3 text-slate-800 hover:bg-gray-100 transition-colors no-underline">
                        <i class="fas fa-leaf text-primary text-sm"></i>
                        <span class="text-sm font-medium">My Orders</span>
                    </a>
                    <form method="POST" action="{{ route('auth.logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-slate-800 hover:bg-gray-100 transition-colors no-underline border-t border-gray-200">
                            <i class="fas fa-sign-out-alt text-red-500 text-sm"></i>
                            <span class="text-sm font-medium">Déconnexion</span>
                        </button>
                    </form>
                </div>
            </div>
            @endauth  

        </div>
      </nav>
    </div>
    @vite(['resources/js/header.js'])
  </header>