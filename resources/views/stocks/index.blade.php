<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Riwayat Transaksi Stok') }}
            </h2>
            <a href="{{ route('stocks.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow">
                + Catat Transaksi Baru
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="overflow-x-auto border rounded-lg border-gray-200">
                    <table class="min-w-full leading-normal text-left">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200">
                                <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanggal</th>
                                <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider">SKU / Barang</th>
                                <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider">Tipe</th>
                                <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider">Kuantitas</th>
                                <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider">Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($transactions as $trx)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-5 py-4 bg-white text-sm text-gray-500 whitespace-nowrap">
                                        {{ $trx->created_at->format('d M Y, H:i') }}
                                    </td>
                                    <td class="px-5 py-4 bg-white text-sm">
                                        <p class="text-gray-900 font-medium whitespace-no-wrap">{{ $trx->item->name ?? 'Barang Dihapus' }}</p>
                                        <p class="text-xs text-gray-500 font-mono">{{ $trx->item->sku ?? '' }}</p>
                                    </td>
                                    <td class="px-5 py-4 bg-white text-sm">
                                        @if($trx->type === 'in')
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Stok Masuk</span>
                                        @else
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Stok Keluar</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 bg-white text-sm font-medium {{ $trx->type === 'in' ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $trx->type === 'in' ? '+' : '-' }}{{ number_format($trx->quantity) }} {{ $trx->item->unit ?? '' }}
                                    </td>
                                    <td class="px-5 py-4 bg-white text-sm text-gray-600">
                                        {{ $trx->note ?: '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-8 bg-white text-sm text-center text-gray-500">
                                        Belum ada riwayat transaksi stok.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                <div class="mt-4">
                    {{ $transactions->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
