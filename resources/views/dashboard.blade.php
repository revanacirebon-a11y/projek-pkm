<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Stok Fotocopy') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('error'))
                <div class="mb-8 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <!-- Stats Cards (Mobile First Responsive) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
                <!-- Card Total Nominal Asset -->
                <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-yellow-500 flex items-center space-x-4">
                    <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total Nominal Aset</p>
                        <p class="text-2xl font-bold text-gray-800">Rp {{ number_format($totalAssetValue, 0, ',', '.') }}</p>
                    </div>
                </div>

                <!-- Card Total Items -->
                <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-blue-500 flex items-center space-x-4">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total Item</p>
                        <p class="text-2xl font-bold text-gray-800">{{ number_format($totalItems) }}</p>
                    </div>
                </div>

                <!-- Card Total Categories -->
                <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-purple-500 flex items-center space-x-4">
                    <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total Kategori</p>
                        <p class="text-2xl font-bold text-gray-800">{{ number_format($totalCategories) }}</p>
                    </div>
                </div>

                <!-- Card Stock In Today -->
                <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-green-500 flex items-center space-x-4">
                    <div class="p-3 rounded-full bg-green-100 text-green-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Stok Masuk (Hari Ini)</p>
                        <p class="text-2xl font-bold text-gray-800">{{ number_format($stockInToday) }}</p>
                    </div>
                </div>
            </div>

            <!-- Low Stock Alert Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8 border border-red-200">
                <div class="px-6 py-4 border-b border-red-200 bg-red-50 flex flex-col sm:flex-row items-start sm:items-center justify-between">
                    <div class="flex items-center text-red-700 mb-2 sm:mb-0">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        <h3 class="text-lg font-bold">Peringatan: Stok Menipis (Di bawah 5 unit)</h3>
                    </div>
                    @if($lowStockItems->count() > 0)
                        <span class="bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-full animate-pulse shadow-sm shadow-red-500/50">{{ $lowStockItems->count() }} Barang</span>
                    @else
                        <span class="bg-green-500 text-white text-xs font-bold px-3 py-1 rounded-full">Aman</span>
                    @endif
                </div>
                <div class="p-0 overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-white">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SKU</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Barang</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Sisa Stok</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($lowStockItems as $item)
                                <tr class="hover:bg-red-50/50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->sku ?? '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $item->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->category->name ?? '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-800 border border-red-200">
                                            {{ $item->quantity }} {{ $item->unit }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <a href="{{ route('stocks.create') }}?item_id={{ $item->id }}" class="text-indigo-600 hover:text-indigo-900 font-semibold bg-indigo-50 px-3 py-1 rounded-md transition-colors hover:bg-indigo-100">Tambah Stok</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                        <div class="flex flex-col items-center justify-center">
                                            <svg class="h-12 w-12 text-green-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <p class="text-gray-600 font-medium">Semua stok barang dalam kondisi aman (≥ 5 unit)</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Chart Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Statistik Pergerakan Stok (7 Hari Terakhir)</h3>
                <!-- Relative container for chart.js responsivity -->
                <div class="relative h-72 w-full">
                    <canvas id="stockChart"></canvas>
                </div>
            </div>

        </div>
    </div>

    <!-- Push script for Chart.js -->
    @push('scripts')
    @endpush
    <!-- Note: In Breeze we usually put it right here since there's no stack defined, or we just put the script directly. Breeze usually doesn't have an @stack('scripts') by default. So script directly below. -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('stockChart').getContext('2d');
            
            const labels = @json($labels);
            const dataIns = @json($dataIns);
            const dataOuts = @json($dataOuts);

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Stok Masuk',
                            data: dataIns,
                            backgroundColor: 'rgba(34, 197, 94, 0.8)', // Tailwind green-500
                            borderRadius: 4,
                        },
                        {
                            label: 'Stok Keluar',
                            data: dataOuts,
                            backgroundColor: 'rgba(239, 68, 68, 0.8)', // Tailwind red-500
                            borderRadius: 4,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>
