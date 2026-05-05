<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4">
            <a href="{{ route('sales.index') }}" class="text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail Penjualan') }} #{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}
            </h2>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl border border-gray-100 print:shadow-none print:border-none">
                
                <!-- Invoice Header -->
                <div class="p-8 border-b border-gray-100 flex justify-between items-start bg-gray-50">
                    <div>
                        <h1 class="text-3xl font-black text-indigo-700 tracking-wider mb-1">INVOICE</h1>
                        <p class="text-gray-500 text-sm">Ref: #{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}</p>
                    </div>
                    <div class="text-right">
                        <h3 class="font-bold text-gray-800 text-lg">FOTOCOPY INVENTARIS</h3>
                        <p class="text-gray-500 text-sm mt-1">Tanggal: {{ $sale->created_at->format('d F Y') }}</p>
                        <p class="text-gray-500 text-sm">Pukul: {{ $sale->created_at->format('H:i') }} WIB</p>
                    </div>
                </div>

                <!-- Customer Info -->
                <div class="p-8 pb-4">
                    <div class="grid grid-cols-2 gap-8">
                        <div>
                            <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Penjualan Kepada</h4>
                            <p class="font-medium text-gray-900 text-lg">{{ $sale->customer_name ?: 'Guest / Pelanggan Umum' }}</p>
                        </div>
                        @if($sale->notes)
                        <div>
                            <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Catatan</h4>
                            <p class="text-gray-700">{{ $sale->notes }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Items Table -->
                <div class="p-8 pt-4">
                    <div class="border rounded-lg overflow-hidden border-gray-200">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">No</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Barang</th>
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Harga</th>
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Qty</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($sale->saleItems as $index => $item)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $index + 1 }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $item->item->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 text-center">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 text-center">{{ $item->quantity }} {{ $item->item->unit ?? 'pcs' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Total -->
                <div class="p-8 pt-0 flex justify-end">
                    <div class="w-1/2">
                        <div class="bg-indigo-50 rounded-xl p-6 border border-indigo-100 flex justify-between items-center">
                            <span class="text-lg font-bold text-indigo-900">Total Pembayaran</span>
                            <span class="text-2xl font-black text-indigo-700">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
                
                <!-- Action Buttons (Hidden on Print) -->
                <div class="p-8 pt-0 flex justify-end space-x-4 print:hidden border-t border-gray-100 mt-6 pt-6">
                    <a href="{{ route('sales.index') }}" class="bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium py-2 px-6 rounded-lg transition duration-150 ease-in-out">
                        Kembali
                    </a>
                    <button onclick="window.print()" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition duration-150 ease-in-out flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                        Cetak Struk
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
