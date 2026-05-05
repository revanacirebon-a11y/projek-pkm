<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Item;
use App\Models\Stock;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Hindari duplikasi jika dijalankan ulang
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Item::truncate();
        Stock::truncate();
        Category::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Create Admin and Staff Users
        User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'staff@staff.com'],
            [
                'name' => 'Staff Operasional',
                'password' => Hash::make('password'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]
        );

        // 2. Create 5 Categories
        $categoriesData = [
            ['name' => 'Kertas', 'description' => 'Berbagai ukuran dan jenis kertas HVS/Karton.'],
            ['name' => 'Tinta & Toner', 'description' => 'Tinta printer, toner mesin fotocopy, dan ribbon.'],
            ['name' => 'Alat Tulis Kantor', 'description' => 'Pulpen, spidol, pensil, penghapus, tipe-x.'],
            ['name' => 'Peralatan Jilid', 'description' => 'Plastik mika, cover jilid, lakban hitam, spiral.'],
            ['name' => 'Sparepart Mesin', 'description' => 'Suku cadang dan perlengkapan mesin fotocopy/printer.'],
        ];

        $categories = [];
        foreach ($categoriesData as $data) {
            $categories[$data['name']] = Category::create($data);
        }

        // 3. Create 10 Items
        $itemsData = [
            ['name' => 'Kertas HVS A4 Sidu 70gsm', 'category_name' => 'Kertas', 'sku' => 'KRT-001', 'unit' => 'Rim', 'price' => 45000, 'stock' => 50],
            ['name' => 'Kertas HVS F4 Sidu 75gsm', 'category_name' => 'Kertas', 'sku' => 'KRT-002', 'unit' => 'Rim', 'price' => 50000, 'stock' => 45],
            ['name' => 'Toner Canon IR 6000', 'category_name' => 'Tinta & Toner', 'sku' => 'TNR-001', 'unit' => 'Pcs', 'price' => 125000, 'stock' => 4], // Low stock alert!
            ['name' => 'Tinta Epson T664 Black', 'category_name' => 'Tinta & Toner', 'sku' => 'TNT-001', 'unit' => 'Botol', 'price' => 85000, 'stock' => 12],
            ['name' => 'Plastik Mika Jilid Bening', 'category_name' => 'Peralatan Jilid', 'sku' => 'JLD-001', 'unit' => 'Pack', 'price' => 35000, 'stock' => 20],
            ['name' => 'Lakban Kain Hitam Daimaru', 'category_name' => 'Peralatan Jilid', 'sku' => 'JLD-002', 'unit' => 'Roll', 'price' => 15000, 'stock' => 30],
            ['name' => 'Pulpen Snowman V-1', 'category_name' => 'Alat Tulis Kantor', 'sku' => 'ATK-001', 'unit' => 'Pack', 'price' => 20000, 'stock' => 15],
            ['name' => 'Staples Max HD-10', 'category_name' => 'Alat Tulis Kantor', 'sku' => 'ATK-002', 'unit' => 'Pcs', 'price' => 12000, 'stock' => 2], // Low stock alert!
            ['name' => 'Drum Mesin Canon IR', 'category_name' => 'Sparepart Mesin', 'sku' => 'SPR-001', 'unit' => 'Unit', 'price' => 450000, 'stock' => 2], // Low stock alert!
            ['name' => 'Kabel Power Mesin Fotocopy', 'category_name' => 'Sparepart Mesin', 'sku' => 'SPR-002', 'unit' => 'Pcs', 'price' => 55000, 'stock' => 5],
        ];

        foreach ($itemsData as $data) {
            $categoryId = $categories[$data['category_name']]->id;
            
            $item = Item::create([
                'category_id' => $categoryId,
                'name' => $data['name'],
                'sku' => $data['sku'],
                'unit' => $data['unit'],
                'price' => $data['price'],
            ]);

            // Insert initial Stock (Triggers StockObserver to update item->quantity automatically)
            Stock::create([
                'item_id' => $item->id,
                'type' => 'in',
                'quantity' => $data['stock'],
                'note' => 'Stok Awal Sistem',
            ]);
        }
    }
}
