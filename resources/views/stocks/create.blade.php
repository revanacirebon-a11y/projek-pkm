<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Catat Transaksi Stok') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if($errors->has('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4 max-w-2xl mx-auto" role="alert">
                    <span class="block sm:inline">{{ $errors->first('error') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 max-w-2xl mx-auto">
                <form action="{{ route('stocks.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="item_id" class="block text-gray-700 text-sm font-bold mb-2">Pilih Barang <span class="text-red-500">*</span></label>
                        <select name="item_id" id="item_id" class="shadow border @error('item_id') border-red-500 @enderror rounded w-full py-2 px-3 text-gray-700 outline-none focus:ring-2 focus:ring-blue-500" required>
                            <option value="">-- Cari Barang --</option>
                            @foreach($items as $item)
                                <option value="{{ $item->id }}" {{ old('item_id') == $item->id ? 'selected' : '' }}>
                                    {{ $item->name }} {{ $item->sku ? '('.$item->sku.')' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('item_id') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="type" class="block text-gray-700 text-sm font-bold mb-2">Jenis Transaksi <span class="text-red-500">*</span></label>
                            <select name="type" id="type" class="shadow border @error('type') border-red-500 @enderror rounded w-full py-2 px-3 text-gray-700 outline-none focus:ring-2 focus:ring-blue-500" required>
                                <option value="">-- Pilih Tipe --</option>
                                <option value="in" {{ old('type') == 'in' ? 'selected' : '' }}>Stok Masuk (+)</option>
                                <option value="out" {{ old('type') == 'out' ? 'selected' : '' }}>Stok Keluar (-)</option>
                            </select>
                            @error('type') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="quantity" class="block text-gray-700 text-sm font-bold mb-2">Kuantitas <span class="text-red-500">*</span></label>
                            <input type="number" name="quantity" id="quantity" value="{{ old('quantity') }}" class="shadow appearance-none border @error('quantity') border-red-500 @enderror rounded w-full py-2 px-3 text-gray-700 outline-none focus:ring-2 focus:ring-blue-500" min="1" required>
                            @error('quantity') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="mb-6">
                        <label for="note" class="block text-gray-700 text-sm font-bold mb-2">Catatan Keterangan</label>
                        <textarea name="note" id="note" rows="3" class="shadow appearance-none border @error('note') border-red-500 @enderror rounded w-full py-2 px-3 text-gray-700 outline-none focus:ring-2 focus:ring-blue-500" placeholder="Opsional: Misal 'Pembelian dari supplier X' atau 'Barang retur'">{{ old('note') }}</textarea>
                        @error('note') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-end space-x-4">
                        <a href="{{ route('stocks.index') }}" class="font-bold text-sm text-gray-600 hover:text-gray-800 transition">Batal</a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded shadow transition">Konfirmasi Transaksi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
