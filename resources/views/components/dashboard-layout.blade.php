<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GreenTech | Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    @include('config.tailwind')
    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-50 text-slate-800 font-sans h-screen flex overflow-hidden">

    <!-- Mobile Header -->
    <div class="md:hidden fixed w-full z-20 bg-white border-b border-gray-200 h-16 flex items-center justify-between px-4">
        <span class="font-serif font-bold text-xl text-primary">GreenTech</span>
        <button id="mobile-menu-btn" class="text-slate-600 focus:outline-none">
            <i class="fas fa-bars text-xl"></i>
        </button>
    </div>

    <!-- Sidebar -->
    <aside id="sidebar" class="bg-white w-64 border-r border-gray-200 flex flex-col fixed inset-y-0 left-0 transform -translate-x-full md:translate-x-0 md:static z-30 transition-transform duration-300 ease-in-out">
        <div class="h-16 flex items-center px-8 border-b border-gray-100">
            <span class="font-serif font-bold text-2xl text-primary tracking-tight">GreenTech</span>
        </div>

        <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-1">
            <p class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Main</p>
            
            <a href="{{ route('dashboard.products') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl @if(request()->routeIs('dashboard.products')) bg-primary/10 text-primary @else text-slate-600 hover:bg-slate-50 hover:text-slate-900 @endif transition-colors">
                <i class="fas fa-box-open w-5 text-center @if(request()->routeIs('dashboard.products')) @else text-slate-400 group-hover:text-slate-600 @endif"></i>
                Products
            </a>

            <a href="{{ route('dashboard.users') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl @if(request()->routeIs('dashboard.users')) bg-primary/10 text-primary @else text-slate-600 hover:bg-slate-50 hover:text-slate-900 @endif transition-colors">
                <i class="fas fa-users w-5 text-center @if(request()->routeIs('dashboard.users')) @else text-slate-400 group-hover:text-slate-600 @endif"></i>
                Users
            </a>
            
            <a href="#" class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition-colors">
                <i class="fas fa-chart-pie w-5 text-center text-slate-400 group-hover:text-slate-600"></i>
                Overview
            </a>

            <a href="#" class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition-colors">
                <i class="fas fa-shopping-bag w-5 text-center text-slate-400 group-hover:text-slate-600"></i>
                Orders
            </a>

            <p class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 mt-8">Configuration</p>

            <a href="#" class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition-colors">
                <i class="fas fa-cog w-5 text-center text-slate-400 group-hover:text-slate-600"></i>
                Settings
            </a>
        </nav>

        <div class="p-4 border-t border-gray-100">
            <div class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors cursor-pointer">
                <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold">
                    {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-slate-900 truncate">{{ Auth::user()->name ?? 'Guest' }}</p>
                    <p class="text-xs text-slate-500 truncate">{{ Auth::user()->email ?? 'guest@example.com' }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('auth.logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors text-slate-500 hover:text-red-500">
                    <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center">
                        <i class="fas fa-sign-out-alt"></i>
                    </div>
                    <span class="text-sm font-medium">Log Out</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Overlay -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-20 hidden md:hidden glass-overlay"></div>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-screen overflow-hidden">
        <!-- Top bar (desktop) -->
        <header class="h-16 bg-white border-b border-gray-200 hidden md:flex items-center justify-between px-8 z-10">
            <div class="text-sm text-slate-500">
                Welcome back, <span class="font-bold text-slate-800">{{ Auth::user()->name ?? 'User' }}</span>
            </div>
            <div class="flex items-center gap-4">
                <button class="w-10 h-10 rounded-full bg-slate-50 hover:bg-slate-100 flex items-center justify-center text-slate-500 transition-colors">
                    <i class="far fa-bell"></i>
                </button>
                <a href="{{ route('home') }}" class="text-sm font-medium text-slate-600 hover:text-primary transition-colors">Return to Site</a>
            </div>
        </header>

        <!-- Content Srcoll Area -->
        <div class="flex-1 overflow-y-auto bg-slate-50 p-4 md:p-8 mt-16 md:mt-0">
            {{ $slot }}
        </div>
    </main>

    <script>
        const btn = document.getElementById('mobile-menu-btn');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');

        function toggleSidebar() {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        if(btn) {
            btn.addEventListener('click', toggleSidebar);
            overlay.addEventListener('click', toggleSidebar);
        }
    </script>
</body>
</html>
