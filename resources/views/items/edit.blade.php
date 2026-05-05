<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Item') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 max-w-2xl mx-auto">
                <form action="{{ route('items.update', $item->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label for="category_id" class="block text-gray-700 text-sm font-bold mb-2">Kategori <span class="text-red-500">*</span></label>
                        <select name="category_id" id="category_id" class="shadow border @error('category_id') border-red-500 @enderror rounded w-full py-2 px-3 text-gray-700 outline-none focus:ring-2 focus:ring-blue-500" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Nama Barang <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name', $item->name) }}" class="shadow appearance-none border @error('name') border-red-500 @enderror rounded w-full py-2 px-3 text-gray-700 outline-none focus:ring-2 focus:ring-blue-500" required>
                        @error('name') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="sku" class="block text-gray-700 text-sm font-bold mb-2">SKU (Stock Keeping Unit)</label>
                        <input type="text" name="sku" id="sku" value="{{ old('sku', $item->sku) }}" class="shadow appearance-none border @error('sku') border-red-500 @enderror rounded w-full py-2 px-3 text-gray-700 font-mono outline-none focus:ring-2 focus:ring-blue-500">
                        @error('sku') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                        <div>
                            <label for="unit" class="block text-gray-700 text-sm font-bold mb-2">Satuan (Unit) <span class="text-red-500">*</span></label>
                            <input type="text" name="unit" id="unit" value="{{ old('unit', $item->unit) }}" placeholder="pcs, kg, box" class="shadow appearance-none border @error('unit') border-red-500 @enderror rounded w-full py-2 px-3 text-gray-700 outline-none focus:ring-2 focus:ring-blue-500" required>
                            @error('unit') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="price" class="block text-gray-700 text-sm font-bold mb-2">Harga / Unit <span class="text-red-500">*</span></label>
                            <input type="number" name="price" id="price" value="{{ old('price', round($item->price)) }}" class="shadow appearance-none border @error('price') border-red-500 @enderror rounded w-full py-2 px-3 text-gray-700 outline-none focus:ring-2 focus:ring-blue-500" min="0" step="any" required>
                            @error('price') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex items-center justify-end space-x-4">
                        <a href="{{ route('items.index') }}" class="font-bold text-sm text-gray-600 hover:text-gray-800 transition">Batal</a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded shadow transition">Perbarui Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
