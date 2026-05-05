<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight print:hidden">
            {{ __('Laporan Stok') }}
        </h2>
    </x-slot>

    <div class="py-12 print:py-0">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg print:shadow-none print:rounded-none">
                <div class="p-6 text-gray-900 print:p-0">
                    
                    <!-- Header Laporan (Only visible when printing) -->
                    <div class="hidden print:block text-center mb-8">
                        <h1 class="text-2xl font-bold">LAPORAN STOK BARANG</h1>
                        <p class="text-gray-600">Tanggal: {{ now()->format('d M Y') }}</p>
                    </div>

                    <!-- Filter Form -->
                    <div class="mb-6 flex justify-between items-center print:hidden">
                        <form action="{{ route('reports.stock') }}" method="GET" class="flex gap-4 items-center">
                            <div>
                                <select name="category_id" id="category_id" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="">-- Semua Kategori --</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Filter
                                </button>
                                @if(request('category_id'))
                                <a href="{{ route('reports.stock') }}" class="ml-2 inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                                    Reset
                                </a>
                                @endif
                            </div>
                        </form>

                        <button onclick="window.print()" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                            Cetak
                        </button>
                    </div>

                    <!-- Report Table -->
                    <div class="overflow-x-auto print:overflow-visible">
                        <table class="min-w-full bg-white border-y border-gray-200 print:border print:border-black print:text-sm">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200 print:bg-white print:border-black">
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider print:border-b print:border-black print:text-black">No</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider print:border-b print:border-black print:text-black">Kode</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider print:border-b print:border-black print:text-black">Nama Barang</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider print:border-b print:border-black print:text-black">Kategori</th>
                                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider print:border-b print:border-black print:text-black">Harga/Unit</th>
                                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider print:border-b print:border-black print:text-black">Sisa Stok</th>
                                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider print:border-b print:border-black print:text-black">Nilai Aset</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 print:divide-black">
                                @forelse($items as $index => $item)
                                    <tr class="hover:bg-gray-50 print:hover:bg-white">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 print:text-black">{{ $index + 1 }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 print:text-black">{{ $item->sku ?? '-' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 print:text-black">{{ $item->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 print:text-black">{{ $item->category->name ?? '-' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right print:text-black">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-center print:text-black font-semibold">{{ $item->quantity }} <span class="text-xs text-gray-500 print:text-black font-normal">{{ $item->unit }}</span></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 text-right print:text-black">Rp {{ number_format($item->quantity * $item->price, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-6 text-center text-sm text-gray-500 print:text-black">Belum ada data barang.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-gray-50 print:bg-white">
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-right font-bold text-sm text-gray-900 print:text-black print:border-t print:border-black uppercase">Total Nilai Aset (Dari data yang ditampilkan):</td>
                                    <td class="px-6 py-4 text-right font-bold text-lg text-emerald-600 print:text-black print:border-t print:border-black">Rp {{ number_format($totalAssetValue, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Footer Laporan (Only visible when printing) -->
                    <div class="hidden print:block mt-16 flex justify-end">
                        <div class="text-center w-64 float-right">
                            <p class="mb-24">Mengetahui,</p>
                            <p class="font-bold border-b border-black inline-block min-w-full pb-1">{{ auth()->user()->name }}</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <style>
        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            @page { margin: 1cm; }
        }
    </style>
    @endpush
</x-app-layout>
