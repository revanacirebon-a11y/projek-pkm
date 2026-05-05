<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4">
            <a href="{{ route('sales.index') }}" class="text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Transaksi Penjualan Baru') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100">
                <div class="p-6">
                    @if ($errors->any())
                        <div class="mb-4 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-red-800">Terdapat Kesalahan</h3>
                                    <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('sales.store') }}" method="POST" x-data="salesForm({{ $itemsWithStock->toJson() }})">
                        @csrf
                        
                        <!-- Informasi Customer -->
                        <div class="mb-8 bg-gray-50 p-4 rounded-lg border border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2">Informasi Pembeli</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="customer_name" class="block text-sm font-medium text-gray-700">Nama Customer (Opsional)</label>
                                    <input type="text" name="customer_name" id="customer_name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Biarkan kosong jika guest">
                                </div>
                                <div>
                                    <label for="notes" class="block text-sm font-medium text-gray-700">Catatan Transaksi</label>
                                    <input type="text" name="notes" id="notes" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Cth: Pembayaran tunai, dsb.">
                                </div>
                            </div>
                        </div>

                        <!-- Daftar Barang -->
                        <div class="mb-8">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-semibold text-gray-800">Daftar Barang</h3>
                                <button type="button" @click="addItem" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-indigo-700 bg-indigo-100 hover:bg-indigo-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                    Tambah Barang
                                </button>
                            </div>

                            <div class="overflow-x-auto border border-gray-200 rounded-lg">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/3">Pilih Barang</th>
                                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider w-1/6">Harga Satuan</th>
                                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider w-1/6">Kuantitas</th>
                                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider w-1/4">Subtotal</th>
                                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        <template x-for="(item, index) in selectedItems" :key="index">
                                            <tr>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <select :name="`items[${index}][item_id]`" x-model="item.item_id" @change="updateItemDetails(index)" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                                        <option value="">-- Pilih Barang --</option>
                                                        <template x-for="option in availableItems" :key="option.id">
                                                            <option :value="option.id" x-text="`${option.name} (Stok: ${option.available_stock})`" :disabled="option.available_stock <= 0"></option>
                                                        </template>
                                                    </select>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                                    <input type="number" :name="`items[${index}][price]`" x-model.number="item.price" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm text-center" readonly>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                                    <input type="number" :name="`items[${index}][quantity]`" x-model.number="item.quantity" min="1" :max="item.max_stock" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm text-center" required>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-right font-semibold text-gray-700">
                                                    Rp <span x-text="formatCurrency(item.price * item.quantity)"></span>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                                    <button type="button" @click="removeItem(index)" class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 p-2 rounded-full transition" title="Hapus Baris">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </button>
                                                </td>
                                            </tr>
                                        </template>
                                        <tr x-show="selectedItems.length === 0">
                                            <td colspan="5" class="px-6 py-8 text-center text-gray-500 text-sm">
                                                Belum ada barang yang ditambahkan. Klik tombol "Tambah Barang".
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tfoot class="bg-gray-50 border-t border-gray-200">
                                        <tr>
                                            <th colspan="3" class="px-6 py-4 text-right text-base font-bold text-gray-900 uppercase">Total Bayar</th>
                                            <th class="px-6 py-4 text-right text-xl font-bold text-indigo-700">
                                                Rp <span x-text="formatCurrency(grandTotal)"></span>
                                            </th>
                                            <th></th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end pt-4 border-t border-gray-100">
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg transition-all duration-200 transform hover:scale-105 flex items-center" :disabled="selectedItems.length === 0 || grandTotal <= 0">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Simpan Transaksi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('salesForm', (itemsData) => ({
                availableItems: itemsData,
                selectedItems: [],
                
                init() {
                    this.addItem(); // Add one empty row by default
                },
                
                addItem() {
                    this.selectedItems.push({
                        item_id: '',
                        price: 0,
                        quantity: 1,
                        max_stock: 0
                    });
                },
                
                removeItem(index) {
                    this.selectedItems.splice(index, 1);
                },
                
                updateItemDetails(index) {
                    const item_id = parseInt(this.selectedItems[index].item_id);
                    if(!item_id) {
                        this.selectedItems[index].price = 0;
                        this.selectedItems[index].max_stock = 0;
                        return;
                    }
                    
                    const item = this.availableItems.find(i => i.id === item_id);
                    if(item) {
                        this.selectedItems[index].price = item.price;
                        this.selectedItems[index].max_stock = item.available_stock;
                        if(this.selectedItems[index].quantity > item.available_stock) {
                            this.selectedItems[index].quantity = item.available_stock;
                        }
                    }
                },
                
                get grandTotal() {
                    return this.selectedItems.reduce((total, item) => {
                        return total + (item.price * item.quantity);
                    }, 0);
                },
                
                formatCurrency(value) {
                    return new Intl.NumberFormat('id-ID').format(value || 0);
                }
            }));
        });
    </script>
    @endpush
</x-app-layout>
