<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manajemen Item / Barang') }}
            </h2>
            <a href="{{ route('items.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow">
                + Tambah Item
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
                <!-- Search bar -->
                <div class="mb-4 flex flex-col md:flex-row md:justify-between md:items-center">
                    <form method="GET" action="{{ route('items.index') }}" class="flex w-full md:w-1/3">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama atau SKU..." class="border border-gray-300 rounded-l px-4 py-2 w-full focus:outline-none focus:ring-1 focus:ring-blue-500 text-sm">
                        <button type="submit" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-r border border-l-0 border-gray-300 text-sm transition font-medium">Cari</button>
                    </form>
                </div>

                <div class="overflow-x-auto border rounded-lg border-gray-200">
                    <table class="min-w-full leading-normal text-left">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200">
                                <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider">SKU</th>
                                <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider">Kategori</th>
                                <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama Barang</th>
                                <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider">Unit</th>
                                <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider">Harga</th>
                                <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($items as $item)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-5 py-4 bg-white text-sm">
                                        <p class="text-gray-900 whitespace-no-wrap font-mono">{{ $item->sku ?: '-' }}</p>
                                    </td>
                                    <td class="px-5 py-4 bg-white text-sm">
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800 whitespace-nowrap">
                                            {{ $item->category->name ?? 'Uncategorized' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 bg-white text-sm">
                                        <p class="text-gray-900 font-medium whitespace-no-wrap">{{ $item->name }}</p>
                                    </td>
                                    <td class="px-5 py-4 bg-white text-sm text-gray-600">
                                        {{ $item->unit }}
                                    </td>
                                    <td class="px-5 py-4 bg-white text-sm font-medium text-gray-900">
                                        Rp {{ number_format($item->price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-5 py-4 bg-white text-sm flex space-x-3 justify-end items-center">
                                        <a href="{{ route('items.edit', $item->id) }}" class="text-blue-600 hover:text-blue-900 font-medium">Edit</a>
                                        <form action="{{ route('items.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus item ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 font-medium">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-8 bg-white text-sm text-center text-gray-500">
                                        Mencari namun tak menemukan apa-apa... Coba kata kunci lain atau tambah item baru!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                <div class="mt-4">
                    {{ $items->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
