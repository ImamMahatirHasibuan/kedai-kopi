<?php
// database/seeders/DatabaseSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\MenuItem;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── ADMIN USER ──────────────────────────────────
        User::create([
            'name'     => 'Admin Kedai Kopi',
            'email'    => 'admin@kedaikopi.com',
            'phone'    => '081234567890',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
            'is_active'=> true,
        ]);

        // ── DEMO USER ───────────────────────────────────
        User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'user@kedaikopi.com',
            'phone'    => '089876543210',
            'password' => Hash::make('user123'),
            'role'     => 'user',
            'is_active'=> true,
        ]);

        // ── MENU ITEMS ──────────────────────────────────
        $menus = [
            // COFFEE
            [
                'name'           => 'Cappuccino',
                'description'    => 'Espresso dengan susu yang dikukus dan busa susu yang lembut.',
                'price'          => 28000,
                'original_price' => 35000,
                'category'       => 'coffee',
                'image_url'      => 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?w=400&q=80',
                'rating'         => 4.8,
                'is_featured'    => true,
                'sort_order'     => 1,
            ],
            [
                'name'           => 'Latte',
                'description'    => 'Espresso dengan susu steamed yang creamy dan halus.',
                'price'          => 28000,
                'original_price' => null,
                'category'       => 'coffee',
                'image_url'      => 'https://images.unsplash.com/photo-1561882468-9110e03e0f78?w=400&q=80',
                'rating'         => 4.7,
                'is_featured'    => false,
                'sort_order'     => 2,
            ],
            [
                'name'           => 'Es Kopi Susu',
                'description'    => 'Kopi susu dingin dengan cita rasa manis dan segar.',
                'price'          => 24000,
                'original_price' => null,
                'category'       => 'coffee',
                'image_url'      => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400&q=80',
                'rating'         => 4.7,
                'is_featured'    => true,
                'sort_order'     => 3,
            ],
            [
                'name'           => 'Americano',
                'description'    => 'Espresso yang diencerkan dengan air panas, rasa kuat dan bold.',
                'price'          => 22000,
                'original_price' => null,
                'category'       => 'coffee',
                'image_url'      => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=400&q=80',
                'rating'         => 4.6,
                'is_featured'    => false,
                'sort_order'     => 4,
            ],
            [
                'name'           => 'Cold Brew',
                'description'    => 'Kopi yang diseduh dingin selama 12 jam, smooth dan tidak asam.',
                'price'          => 30000,
                'original_price' => null,
                'category'       => 'coffee',
                'image_url'      => 'https://images.unsplash.com/photo-1517701604599-bb29b565090c?w=400&q=80',
                'rating'         => 4.8,
                'is_featured'    => false,
                'sort_order'     => 5,
            ],
            // NON COFFEE
            [
                'name'           => 'Matcha Latte',
                'description'    => 'Matcha Jepang berkualitas tinggi dengan susu fresh.',
                'price'          => 28000,
                'original_price' => null,
                'category'       => 'noncoffee',
                'image_url'      => 'https://images.unsplash.com/photo-1536256263959-770b48d82b0a?w=400&q=80',
                'rating'         => 4.8,
                'is_featured'    => false,
                'sort_order'     => 6,
            ],
            [
                'name'           => 'Teh Tarik',
                'description'    => 'Teh khas dengan susu yang ditarik hingga berbusa sempurna.',
                'price'          => 18000,
                'original_price' => null,
                'category'       => 'noncoffee',
                'image_url'      => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400&q=80',
                'rating'         => 4.5,
                'is_featured'    => false,
                'sort_order'     => 7,
            ],
            [
                'name'           => 'Cokelat Panas',
                'description'    => 'Cokelat belgia premium yang hangat dan kaya rasa.',
                'price'          => 25000,
                'original_price' => null,
                'category'       => 'noncoffee',
                'image_url'      => 'https://images.unsplash.com/photo-1542990253-a781e04e2b74?w=400&q=80',
                'rating'         => 4.6,
                'is_featured'    => false,
                'sort_order'     => 8,
            ],
            // SNACK
            [
                'name'           => 'Spaghetti Carbonara',
                'description'    => 'Spaghetti dengan saus krim, bacon, dan parmesan.',
                'price'          => 35000,
                'original_price' => null,
                'category'       => 'snack',
                'image_url'      => 'https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9?w=400&q=80',
                'rating'         => 4.9,
                'is_featured'    => true,
                'sort_order'     => 9,
            ],
            [
                'name'           => 'French Fries',
                'description'    => 'Kentang goreng renyah dengan bumbu BBQ atau keju.',
                'price'          => 20000,
                'original_price' => null,
                'category'       => 'snack',
                'image_url'      => 'https://images.unsplash.com/photo-1576107232684-1279f390859f?w=400&q=80',
                'rating'         => 4.6,
                'is_featured'    => false,
                'sort_order'     => 10,
            ],
            [
                'name'           => 'Croissant',
                'description'    => 'Croissant butter lapis-lapis yang renyah di luar, lembut di dalam.',
                'price'          => 22000,
                'original_price' => null,
                'category'       => 'snack',
                'image_url'      => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=400&q=80',
                'rating'         => 4.5,
                'is_featured'    => false,
                'sort_order'     => 11,
            ],
            // DESSERT
            [
                'name'           => 'Cheesecake',
                'description'    => 'New York cheesecake creamy dengan topping strawberry.',
                'price'          => 28000,
                'original_price' => 35000,
                'category'       => 'dessert',
                'image_url'      => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?w=400&q=80',
                'rating'         => 4.7,
                'is_featured'    => true,
                'sort_order'     => 12,
            ],
            [
                'name'           => 'Chocolate Cake',
                'description'    => 'Kue cokelat moist dengan lapisan ganache cokelat belgia.',
                'price'          => 22000,
                'original_price' => null,
                'category'       => 'dessert',
                'image_url'      => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=400&q=80',
                'rating'         => 4.7,
                'is_featured'    => false,
                'sort_order'     => 13,
            ],
            [
                'name'           => 'Tiramisu',
                'description'    => 'Tiramisu klasik Italia dengan mascarpone dan espresso.',
                'price'          => 32000,
                'original_price' => null,
                'category'       => 'dessert',
                'image_url'      => 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?w=400&q=80',
                'rating'         => 4.9,
                'is_featured'    => false,
                'sort_order'     => 14,
            ],
        ];

        foreach ($menus as $menu) {
            MenuItem::create($menu);
        }
    }
}
