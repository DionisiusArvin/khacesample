<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use App\Models\Table;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Admin User ---
        User::create([
            'name' => 'Admin KHACE',
            'email' => 'admin@khace.id',
            'phone' => '081234567890',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // --- Tables (matching SVG floor plan) ---
        $tables = [
            // Indoor — Row 1 (near bar)
            ['table_number' => 'T1', 'capacity' => 2, 'x_pos' => 80,  'y_pos' => 150, 'zone' => 'Indoor'],
            ['table_number' => 'T2', 'capacity' => 2, 'x_pos' => 200, 'y_pos' => 150, 'zone' => 'Indoor'],
            ['table_number' => 'T3', 'capacity' => 4, 'x_pos' => 325, 'y_pos' => 150, 'zone' => 'Indoor'],
            ['table_number' => 'T4', 'capacity' => 2, 'x_pos' => 450, 'y_pos' => 150, 'zone' => 'Indoor'],
            ['table_number' => 'T5', 'capacity' => 2, 'x_pos' => 570, 'y_pos' => 150, 'zone' => 'Indoor'],
            // Indoor — Row 2 (middle)
            ['table_number' => 'T6', 'capacity' => 4, 'x_pos' => 80,  'y_pos' => 260, 'zone' => 'Indoor'],
            ['table_number' => 'T7', 'capacity' => 6, 'x_pos' => 200, 'y_pos' => 260, 'zone' => 'Indoor'],
            ['table_number' => 'T8', 'capacity' => 4, 'x_pos' => 450, 'y_pos' => 260, 'zone' => 'Indoor'],
            ['table_number' => 'T9', 'capacity' => 6, 'x_pos' => 570, 'y_pos' => 260, 'zone' => 'Indoor'],
            // Outdoor
            ['table_number' => 'O1', 'capacity' => 4, 'x_pos' => 100, 'y_pos' => 510, 'zone' => 'Outdoor'],
            ['table_number' => 'O2', 'capacity' => 4, 'x_pos' => 250, 'y_pos' => 510, 'zone' => 'Outdoor'],
            ['table_number' => 'O3', 'capacity' => 4, 'x_pos' => 400, 'y_pos' => 510, 'zone' => 'Outdoor'],
            ['table_number' => 'O4', 'capacity' => 4, 'x_pos' => 550, 'y_pos' => 510, 'zone' => 'Outdoor'],
        ];

        foreach ($tables as $t) {
            Table::create($t);
        }

        // --- Menu Items (migrated from hardcoded Blade data) ---
        $items = [
            ['name' => 'Signature Latte',         'price' => 45000,  'category' => 'kopi',     'description' => 'Espresso shot ganda dengan susu oat dan latte art spesial',       'badge' => 'Best Seller', 'image_path' => 'https://images.unsplash.com/photo-1541167760496-9af0ab2f0624?w=600&q=80'],
            ['name' => 'Cappuccino Classic',       'price' => 38000,  'category' => 'kopi',     'description' => 'Espresso, steamed milk, dan foam tebal sempurna',                  'badge' => null,          'image_path' => 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?w=600&q=80'],
            ['name' => 'Cold Brew Tonic',          'price' => 42000,  'category' => 'kopi',     'description' => 'Cold brew 18 jam dengan tonic water dan irisan jeruk',              'badge' => null,          'image_path' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=600&q=80'],
            ['name' => 'Espresso Martini',         'price' => 55000,  'category' => 'kopi',     'description' => 'Espresso, vodka, dan coffee liqueur — signature cocktail',          'badge' => 'Baru',        'image_path' => 'https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?w=600&q=80'],
            ['name' => 'Matcha Affogato',          'price' => 52000,  'category' => 'non-kopi', 'description' => 'Es krim vanilla dengan shot matcha premium Uji',                    'badge' => 'Baru',        'image_path' => 'https://images.unsplash.com/photo-1515823064-d6e0c04616a7?w=600&q=80'],
            ['name' => 'Chocolate Frappe',         'price' => 48000,  'category' => 'non-kopi', 'description' => 'Dark chocolate Belgium dengan whipped cream dan cacao nibs',        'badge' => null,          'image_path' => 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=600&q=80'],
            ['name' => 'Fresh Juice Trio',         'price' => 35000,  'category' => 'non-kopi', 'description' => 'Kombinasi segar dari jeruk, wortel, dan apel hijau',                'badge' => null,          'image_path' => 'https://images.unsplash.com/photo-1622597467836-f3285f2131b8?w=600&q=80'],
            ['name' => 'Truffle Mushroom Pasta',   'price' => 85000,  'category' => 'makanan',  'description' => 'Fettuccine homemade dengan saus truffle dan jamur porcini',         'badge' => 'Chef Pick',   'image_path' => 'https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9?w=600&q=80'],
            ['name' => 'Wagyu Burger',             'price' => 120000, 'category' => 'makanan',  'description' => 'Patty wagyu A5 dengan brioche bun dan truffle aioli',               'badge' => 'Premium',     'image_path' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=600&q=80'],
            ['name' => 'Chicken Katsu Rice',       'price' => 65000,  'category' => 'makanan',  'description' => 'Ayam katsu renyah dengan nasi Jepang dan curry sauce',              'badge' => null,          'image_path' => 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?w=600&q=80'],
            ['name' => 'Caesar Salad',             'price' => 55000,  'category' => 'makanan',  'description' => 'Romaine, parmesan, crouton, dan homemade caesar dressing',          'badge' => 'Vegan Option','image_path' => 'https://images.unsplash.com/photo-1546793665-c74683f339c1?w=600&q=80'],
            ['name' => 'Basque Cheesecake',        'price' => 55000,  'category' => 'dessert',  'description' => 'Burnt cheesecake ala San Sebastián dengan berry compote',           'badge' => 'Best Seller', 'image_path' => 'https://images.unsplash.com/photo-1533134242443-d4fd215305ad?w=600&q=80'],
            ['name' => 'Tiramisu',                 'price' => 48000,  'category' => 'dessert',  'description' => 'Classic tiramisu dengan mascarpone dan espresso asli',               'badge' => null,          'image_path' => 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?w=600&q=80'],
            ['name' => 'Croffle Ice Cream',        'price' => 42000,  'category' => 'dessert',  'description' => 'Waffle-croissant renyah dengan gelato dan maple syrup',             'badge' => 'Baru',        'image_path' => 'https://images.unsplash.com/photo-1567171466295-4afa63d45416?w=600&q=80'],
        ];

        foreach ($items as $item) {
            MenuItem::create($item);
        }
    }
}
