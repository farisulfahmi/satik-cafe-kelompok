<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\MenuCategory;
use App\Models\ShiftHandover;
use App\Models\ShiftStockItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SatikCafeSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::updateOrCreate(
            ['email' => 'owner@satikcafe.test'],
            [
                'name' => 'Owner Satik Cafe',
                'password' => Hash::make('password123'),
                'role' => 'owner',
            ]
        );

        $headBarista = User::updateOrCreate(
            ['email' => 'headbarista@satikcafe.test'],
            [
                'name' => 'Head Barista Satik',
                'password' => Hash::make('password123'),
                'role' => 'head_barista',
            ]
        );

        $barista = User::updateOrCreate(
            ['email' => 'barista@satikcafe.test'],
            [
                'name' => 'Barista Satik',
                'password' => Hash::make('password123'),
                'role' => 'barista',
            ]
        );

        $categoriesData = [
            ['name' => 'Kopi Signature', 'description' => 'Racikan espresso dan kopi susu khas Satik Cafe.', 'is_active' => true],
            ['name' => 'Manual Brew', 'description' => 'Seduhan filter V60 dan Japanese iced coffee.', 'is_active' => true],
            ['name' => 'Non-Kopi & Matcha', 'description' => 'Minuman segar matcha, cokelat, dan teh.', 'is_active' => true],
            ['name' => 'Pastry & Camilan', 'description' => 'Teman ngopi hangat dan camilan gurih.', 'is_active' => true],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['name']] = MenuCategory::updateOrCreate(
                ['slug' => Str::slug($cat['name'])],
                [
                    'name' => $cat['name'],
                    'description' => $cat['description'],
                    'is_active' => $cat['is_active'],
                ]
            );
        }

        $menusData = [
            ['category' => 'Kopi Signature', 'name' => 'Kopi Susu Gula Aren Satik', 'description' => 'Espresso house blend dengan susu segar dan gula aren asli.', 'harga' => 22000, 'is_best_seller' => true, 'is_available' => true],
            ['category' => 'Kopi Signature', 'name' => 'Caramel Sea Salt Latte', 'description' => 'Latte lembut dengan saus karamel dan sentuhan sea salt.', 'harga' => 26000, 'is_best_seller' => true, 'is_available' => true],
            ['category' => 'Kopi Signature', 'name' => 'Iced Americano Klasik', 'description' => 'Double shot espresso dengan air dingin menyegarkan.', 'harga' => 18000, 'is_best_seller' => false, 'is_available' => true],
            ['category' => 'Manual Brew', 'name' => 'V60 Flores Manggarai', 'description' => 'Seduhan V60 dengan aroma gula merah dan jeruk tipis.', 'harga' => 28000, 'is_best_seller' => true, 'is_available' => true],
            ['category' => 'Manual Brew', 'name' => 'V60 Gayo Wine', 'description' => 'Profil buah matang dan body seimbang.', 'harga' => 30000, 'is_best_seller' => false, 'is_available' => true],
            ['category' => 'Non-Kopi & Matcha', 'name' => 'Uji Matcha Latte', 'description' => 'Bubuk matcha pilihan dengan susu dingin atau hangat.', 'harga' => 25000, 'is_best_seller' => true, 'is_available' => true],
            ['category' => 'Non-Kopi & Matcha', 'name' => 'Dark Choco Frappe', 'description' => 'Cokelat pekat dengan tekstur dingin yang creamy.', 'harga' => 24000, 'is_best_seller' => false, 'is_available' => true],
            ['category' => 'Non-Kopi & Matcha', 'name' => 'Lychee Tea Segar', 'description' => 'Teh hitam dingin dengan buah leci manis.', 'harga' => 19000, 'is_best_seller' => false, 'is_available' => true],
            ['category' => 'Pastry & Camilan', 'name' => 'Butter Croissant', 'description' => 'Pastry berlapis renyah di luar dan lembut di dalam.', 'harga' => 21000, 'is_best_seller' => true, 'is_available' => true],
            ['category' => 'Pastry & Camilan', 'name' => 'Cireng Bumbu Rujak', 'description' => 'Camilan hangat renyah disajikan dengan sambal rujak kacang.', 'harga' => 16000, 'is_best_seller' => false, 'is_available' => true],
            ['category' => 'Pastry & Camilan', 'name' => 'Kentang Goreng Truffle', 'description' => 'Potongan kentang renyah dengan taburan keju dan parsley.', 'harga' => 20000, 'is_best_seller' => false, 'is_available' => false],
        ];

        foreach ($menusData as $item) {
            Menu::updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'menu_category_id' => $categories[$item['category']]->id,
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'harga' => $item['harga'],
                    'foto' => null,
                    'is_best_seller' => $item['is_best_seller'],
                    'is_available' => $item['is_available'],
                ]
            );
        }

        $handover = ShiftHandover::updateOrCreate(
            [
                'tanggal' => now()->toDateString(),
                'shift' => 'Pagi',
                'barista_id' => $barista->id,
            ],
            [
                'catatan' => 'Diverifikasi oleh ' . $headBarista->name . '. Mesin espresso siap, cek stok susu UHT & biji kopi.',
            ]
        );

        $stockItems = [
            ['item_name' => 'Susu UHT Full Cream', 'unit' => 'Liter', 'opening_stock' => 12.00, 'closing_stock' => 4.50, 'minimum_stock' => 5.00],
            ['item_name' => 'Biji Kopi House Blend', 'unit' => 'Kg', 'opening_stock' => 5.00, 'closing_stock' => 2.20, 'minimum_stock' => 2.50],
            ['item_name' => 'Gula Aren Cair', 'unit' => 'Botol', 'opening_stock' => 6.00, 'closing_stock' => 3.00, 'minimum_stock' => 2.00],
            ['item_name' => 'Cup Plastik 12oz + Lid', 'unit' => 'Pack', 'opening_stock' => 4.00, 'closing_stock' => 1.50, 'minimum_stock' => 2.00],
        ];

        $handover->stockItems()->delete();
        foreach ($stockItems as $stock) {
            ShiftStockItem::create([
                'shift_handover_id' => $handover->id,
                'item_name' => $stock['item_name'],
                'unit' => $stock['unit'],
                'opening_stock' => $stock['opening_stock'],
                'closing_stock' => $stock['closing_stock'],
                'minimum_stock' => $stock['minimum_stock'],
            ]);
        }

        $this->command?->info(
            'SatikCafeSeeder selesai (Owner: ' . $owner->email . ', Head Barista: ' . $headBarista->email . ', Barista: ' . $barista->email . ').'
        );
    }
}