<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        <!-- Fallback Tailwind CSS & Alpine.js via CDN (No Vite needed) -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        @stack('scripts')
    </head>
    <body class="font-sans antialiased text-gray-900">
        <!-- Wrapper Alpine.js untuk mengatur Sidebar state -->
        <div x-data="{ sidebarOpen: false }" class="flex h-screen bg-gray-100">
            
            <!-- Sidebar -->
            @include('layouts.sidebar')

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col overflow-hidden">
                
                <!-- Topbar Navigation -->
                <header class="flex items-center justify-between px-6 py-4 bg-white shadow-sm border-b border-gray-100 lg:justify-end print:hidden">
                    
                    <!-- Mobile Hamburger Button -->
                    <div class="flex items-center lg:hidden">
                        <button @click="sidebarOpen = true" class="text-gray-500 focus:outline-none hover:text-indigo-600 transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- User Account Dropdown -->
                    <div class="flex items-center">
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="flex items-center text-sm font-medium text-gray-600 hover:text-indigo-600 focus:outline-none transition duration-150 ease-in-out bg-gray-50 px-3 py-2 rounded-md border border-gray-200">
                                    <div class="text-xs uppercase font-bold text-gray-500 mr-2 border-r pr-2 border-gray-300 hidden sm:block">{{ auth()->user()->role }}</div>
                                    <div>{{ Auth::user()->name }}</div>
                                    <div class="ml-1">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link :href="route('profile.edit')" class="text-gray-700 font-medium">
                                    {{ __('Profile') }}
                                </x-dropdown-link>

                                <!-- Authentication -->
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')"
                                            onclick="event.preventDefault(); this.closest('form').submit();" class="text-red-600 font-medium hover:text-white hover:bg-red-600">
                                        {{ __('Log Out') }}
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                </header>

                <!-- Scrollable Main Content -->
                <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50">
                    
                    <!-- Page Heading (Optional) -->
                    @isset($header)
                        <div class="bg-white shadow">
                            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 print:hidden">
                                {{ $header }}
                            </div>
                        </div>
                    @endisset

                    <!-- Slot Content -->
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 print:py-0">
                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>
