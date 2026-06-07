<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        $categories = collect([
            ['name' => 'Elektronik', 'description' => 'Perangkat elektronik dan gadget.'],
            ['name' => 'Fashion', 'description' => 'Pakaian dan aksesori trendi.'],
            ['name' => 'Rumah Tangga', 'description' => 'Peralatan rumah tangga dan kebutuhan sehari-hari.'],
            ['name' => 'Kesehatan', 'description' => 'Produk kesehatan dan perawatan pribadi.'],
            ['name' => 'Olahraga', 'description' => 'Perlengkapan olahraga dan kebugaran.'],
        ])->map(fn($item) => Category::firstOrCreate(
            ['name' => $item['name']],
            ['description' => $item['description']]
        ));

        $tags = collect([
            'Baru',
            'Promo',
            'Terlaris',
            'Diskon',
            'Rekomendasi',
            'Populer',
            'Eksklusif',
            'Ramah Lingkungan',
            'Best Seller',
            'Trending',
        ])->map(fn($name) => Tag::firstOrCreate(['name' => $name]));

        $productData = [
            ['category' => 'Elektronik', 'name' => 'Smartphone AMOLED', 'description' => 'Smartphone dengan layar AMOLED, kamera 64MP, dan baterai tahan lama.', 'price' => 4500000, 'stock' => 12],
            ['category' => 'Elektronik', 'name' => 'Laptop Gaming', 'description' => 'Laptop performa tinggi dengan GPU terbaru untuk gaming dan produktivitas.', 'price' => 15000000, 'stock' => 7],
            ['category' => 'Elektronik', 'name' => 'Headphone Noise Cancelling', 'description' => 'Headphone wireless dengan peredam kebisingan aktif.', 'price' => 850000, 'stock' => 15],
            ['category' => 'Fashion', 'name' => 'Sneakers Casual', 'description' => 'Sepatu sneakers nyaman untuk gaya kasual sehari-hari.', 'price' => 325000, 'stock' => 20],
            ['category' => 'Fashion', 'name' => 'Jaket Denim', 'description' => 'Jaket denim klasik dengan potongan modern.', 'price' => 420000, 'stock' => 10],
            ['category' => 'Fashion', 'name' => 'Tas Selempang', 'description' => 'Tas selempang minimalis untuk aktivitas urban.', 'price' => 190000, 'stock' => 18],
            ['category' => 'Rumah Tangga', 'name' => 'Set Panci Stainless', 'description' => 'Set panci yang kuat dan mudah dibersihkan untuk dapur Anda.', 'price' => 520000, 'stock' => 8],
            ['category' => 'Rumah Tangga', 'name' => 'Vacuum Mini', 'description' => 'Vacuum cleaner portable untuk membersihkan rumah dengan cepat.', 'price' => 275000, 'stock' => 14],
            ['category' => 'Rumah Tangga', 'name' => 'Rak Sepatu', 'description' => 'Rak sepatu sederhana untuk menyimpan sepatu rapi.', 'price' => 120000, 'stock' => 25],
            ['category' => 'Kesehatan', 'name' => 'Suplemen Vitamin', 'description' => 'Vitamin multivitamin untuk menjaga daya tahan tubuh.', 'price' => 180000, 'stock' => 30],
            ['category' => 'Kesehatan', 'name' => 'Masker Kain', 'description' => 'Masker kain reusable dengan filter tambahan.', 'price' => 45000, 'stock' => 50],
            ['category' => 'Kesehatan', 'name' => 'Thermometer Digital', 'description' => 'Thermometer digital akurat untuk pemantauan kesehatan keluarga.', 'price' => 95000, 'stock' => 12],
            ['category' => 'Olahraga', 'name' => 'Matras Yoga', 'description' => 'Matras yoga tebal dan nyaman untuk latihan di rumah.', 'price' => 170000, 'stock' => 22],
            ['category' => 'Olahraga', 'name' => 'Dumbbell Set', 'description' => 'Set dumbbell adjustable untuk latihan kekuatan.', 'price' => 620000, 'stock' => 9],
            ['category' => 'Olahraga', 'name' => 'Sepeda Statis', 'description' => 'Sepeda statis untuk olahraga ringan di rumah.', 'price' => 1800000, 'stock' => 5],
            ['category' => 'Elektronik', 'name' => 'Smartwatch Sport', 'description' => 'Smartwatch dengan pelacak detak jantung dan GPS.', 'price' => 950000, 'stock' => 13],
            ['category' => 'Fashion', 'name' => 'Kacamata Hitam', 'description' => 'Kacamata hitam UV protection dengan desain modern.', 'price' => 145000, 'stock' => 27],
            ['category' => 'Rumah Tangga', 'name' => 'Blender Portable', 'description' => 'Blender portable untuk smoothie dan jus sehat.', 'price' => 280000, 'stock' => 16],
            ['category' => 'Kesehatan', 'name' => 'Essential Oils', 'description' => 'Paket essential oils untuk relaksasi dan kesejahteraan.', 'price' => 150000, 'stock' => 21],
            ['category' => 'Fashion', 'name' => 'Jam Tangan Kulit', 'description' => 'Jam tangan elegan dengan tali kulit asli.', 'price' => 720000, 'stock' => 11],
        ];

        $products = collect($productData)->map(function ($item) use ($categories, $tags) {
            $product = Product::firstOrCreate(
                ['name' => $item['name']],
                [
                    'category_id' => $categories->firstWhere('name', $item['category'])->id,
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'is_active' => true,
                ]
            );

            $product->tags()->sync($tags->random(rand(1, 3))->pluck('id')->toArray());

            return $product;
        });

        $user = User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => bcrypt('password')]
        );

        $orderStatuses = ['pending', 'paid', 'shipped', 'done'];

        if (Order::count() === 0) {
            foreach (range(1, 5) as $index) {
                $orderProducts = $products->random(rand(2, 4));
                $order = Order::create([
                    'user_id' => $user->id,
                    'status' => $orderStatuses[array_rand($orderStatuses)],
                    'total_price' => 0,
                ]);

            $totalPrice = 0;
            foreach ($orderProducts as $product) {
                $quantity = rand(1, 3);
                $price = $product->price;
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $price,
                ]);
                $totalPrice += $price * $quantity;
            }

            $order->update(['total_price' => $totalPrice]);
            }
        }
    }
}
