<!-- Mobile Sidebar Backdrop -->
<div x-show="sidebarOpen" 
     x-transition.opacity 
     class="fixed inset-0 z-20 bg-gray-900 bg-opacity-60 backdrop-blur-sm lg:hidden print:hidden" 
     @click="sidebarOpen = false" 
     style="display: none;"></div>

<!-- Sidebar Container -->
<div :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
     class="fixed inset-y-0 left-0 z-30 w-64 bg-gray-900 text-white transition-transform duration-300 transform lg:static lg:translate-x-0 flex flex-col shadow-2xl lg:shadow-none print:hidden">
    
    <!-- App Logo / Header -->
    <div class="flex items-center justify-center h-[73px] bg-gray-950 border-b border-gray-800 shrink-0">
        <a href="{{ route('dashboard') }}" class="text-xl font-black text-white flex items-center space-x-2 tracking-wider">
            <div class="p-2 bg-indigo-600 rounded-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
            </div>
            <span>FOTOCOPY</span>
        </a>
    </div>

    <!-- Navigation Links -->
    <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
        <!-- Badge Title -->
        <p class="px-4 text-xs font-bold text-gray-500 uppercase tracking-widest mb-4">Menu Utama</p>

        <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-500/20 font-semibold' : 'text-gray-400 hover:bg-gray-800 hover:text-white font-medium' }}">
            <!-- Heroicon: outline/home -->
            <svg class="w-6 h-6 mr-3 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            Dashboard
        </a>

        <!-- Penjualan -->
        <a href="{{ route('sales.index') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('sales.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-500/20 font-semibold' : 'text-gray-400 hover:bg-gray-800 hover:text-white font-medium' }}">
            <!-- Heroicon: outline/shopping-cart -->
            <svg class="w-6 h-6 mr-3 {{ request()->routeIs('sales.*') ? 'text-white' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
            Penjualan
        </a>

        @if(auth()->user() && auth()->user()->role === 'admin')
            <p class="px-4 text-xs font-bold text-gray-500 uppercase tracking-widest mt-8 mb-4 border-t border-gray-800 pt-6">Manajemen Data</p>

            <!-- Kategori -->
            <a href="{{ route('categories.index') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('categories.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-500/20 font-semibold' : 'text-gray-400 hover:bg-gray-800 hover:text-white font-medium' }}">
                <!-- Heroicon: outline/tag -->
                <svg class="w-6 h-6 mr-3 {{ request()->routeIs('categories.*') ? 'text-white' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                </svg>
                Kategori
            </a>

            <!-- Barang -->
            <a href="{{ route('items.index') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('items.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-500/20 font-semibold' : 'text-gray-400 hover:bg-gray-800 hover:text-white font-medium' }}">
                <!-- Heroicon: outline/cube -->
                <svg class="w-6 h-6 mr-3 {{ request()->routeIs('items.*') ? 'text-white' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                </svg>
                Barang
            </a>

            <p class="px-4 text-xs font-bold text-gray-500 uppercase tracking-widest mt-8 mb-4 border-t border-gray-800 pt-6">Transaksi & Laporan</p>

            <!-- Transaksi Stok -->
            <a href="{{ route('stocks.index') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('stocks.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-500/20 font-semibold' : 'text-gray-400 hover:bg-gray-800 hover:text-white font-medium' }}">
                <!-- Heroicon: outline/switch-horizontal -->
                <svg class="w-6 h-6 mr-3 {{ request()->routeIs('stocks.*') ? 'text-white' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                </svg>
                Transaksi Stok
            </a>

            <!-- Laporan Stok -->
            <a href="{{ route('reports.stock') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('reports.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-500/20 font-semibold' : 'text-gray-400 hover:bg-gray-800 hover:text-white font-medium' }}">
                <!-- Heroicon: outline/document-report -->
                <svg class="w-6 h-6 mr-3 {{ request()->routeIs('reports.*') ? 'text-white' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Laporan Stok
            </a>
            
            <p class="px-4 text-xs font-bold text-gray-500 uppercase tracking-widest mt-8 mb-4 border-t border-gray-800 pt-6">Pengaturan</p>

            <!-- Manajemen User -->
            <a href="{{ route('users.index') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('users.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-500/20 font-semibold' : 'text-gray-400 hover:bg-gray-800 hover:text-white font-medium' }}">
                <!-- Heroicon: outline/users -->
                <svg class="w-6 h-6 mr-3 {{ request()->routeIs('users.*') ? 'text-white' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                Manajemen User
            </a>
        @endif
    </nav>

    <!-- Sidebar Footer Profile Mini (Optional but looks great) -->
    <div class="p-4 border-t border-gray-800 bg-gray-950">
        <a href="{{ route('profile.edit') }}" class="flex items-center w-full px-3 py-2 -mx-2 hover:bg-gray-800 rounded-lg transition-colors group">
            <div class="flex-shrink-0">
                <div class="w-10 h-10 rounded-full bg-indigo-600 flex items-center justify-center text-white font-bold shadow-inner">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
            </div>
            <div class="ml-3 truncate">
                <p class="text-sm font-medium text-gray-200 group-hover:text-white">{{ Auth::user()->name }}</p>
                <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
            </div>
        </a>
    </div>
</div>
