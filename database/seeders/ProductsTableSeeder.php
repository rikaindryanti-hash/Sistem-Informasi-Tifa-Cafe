<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class ProductsTableSeeder extends Seeder
{
    public function run()
    {
        // Ambil kategori
        $kopi = Category::where('name', 'Kopi')->first();
        $nonKopi = Category::where('name', 'Non-Kopi')->first();
        $makananRingan = Category::where('name', 'Makanan Ringan')->first();
        $makananBerat = Category::where('name', 'Makanan Berat')->first();
        $dessert = Category::where('name', 'Dessert')->first();

        // Produk Kopi
        $products = [
            ['name' => 'Espresso', 'description' => 'Kopi hitam pekat dengan rasa yang kuat dan aroma khas', 'price' => 25000, 'category_id' => $kopi->id],
            ['name' => 'Cappuccino', 'description' => 'Kopi dengan buih susu yang lembut dan dusting coklat', 'price' => 35000, 'category_id' => $kopi->id],
            ['name' => 'Latte', 'description' => 'Kopi susu yang creamy dengan foam tipis di atas', 'price' => 35000, 'category_id' => $kopi->id],
            ['name' => 'Americano', 'description' => 'Espresso dengan air panas, cocok untuk pecinta kopi hitam', 'price' => 28000, 'category_id' => $kopi->id],
            ['name' => 'Mocha', 'description' => 'Perpaduan kopi, coklat, dan susu yang harmonis', 'price' => 38000, 'category_id' => $kopi->id],
            
            // Non Kopi
            ['name' => 'Chocolate', 'description' => 'Minuman coklat hangat dengan whipped cream', 'price' => 30000, 'category_id' => $nonKopi->id],
            ['name' => 'Vanilla Milkshake', 'description' => 'Susu kocok vanilla dengan topping krim', 'price' => 32000, 'category_id' => $nonKopi->id],
            ['name' => 'Strawberry Smoothie', 'description' => 'Smoothie stroberi segar dengan potongan buah', 'price' => 35000, 'category_id' => $nonKopi->id],
            ['name' => 'Matcha Latte', 'description' => 'Minuman matcha dengan susu pilihan', 'price' => 38000, 'category_id' => $nonKopi->id],
            
            // Makanan Ringan
            ['name' => 'French Fries', 'description' => 'Kentang goreng renyah dengan saus pilihan', 'price' => 25000, 'category_id' => $makananRingan->id],
            ['name' => 'Onion Ring', 'description' => 'Cincin bawang goreng crispy', 'price' => 22000, 'category_id' => $makananRingan->id],
            ['name' => 'Pisang Goreng', 'description' => 'Pisang goreng dengan madu dan keju', 'price' => 20000, 'category_id' => $makananRingan->id],
            ['name' => 'Roti Bakar', 'description' => 'Roti gandum bakar dengan selai pilihan', 'price' => 18000, 'category_id' => $makananRingan->id],
            
            // Makanan Berat
            ['name' => 'Nasi Goreng', 'description' => 'Nasi goreng spesial dengan telur dan kerupuk', 'price' => 35000, 'category_id' => $makananBerat->id],
            ['name' => 'Mie Goreng', 'description' => 'Mie goreng lezat dengan sayuran segar', 'price' => 32000, 'category_id' => $makananBerat->id],
            ['name' => 'Chicken Katsu', 'description' => 'Ayam katsu dengan nasi dan saus spesial', 'price' => 42000, 'category_id' => $makananBerat->id],
            ['name' => 'Spaghetti Carbonara', 'description' => 'Spaghetti dengan saus krim dan keju', 'price' => 45000, 'category_id' => $makananBerat->id],
            
            // Dessert
            ['name' => 'Cheesecake', 'description' => 'Kue keju lembut dengan saus strawberry', 'price' => 28000, 'category_id' => $dessert->id],
            ['name' => 'Brownies', 'description' => 'Brownies coklat dengan kacang almond', 'price' => 25000, 'category_id' => $dessert->id],
            ['name' => 'Ice Cream', 'description' => 'Es krim vanila/chocolate dengan topping', 'price' => 20000, 'category_id' => $dessert->id],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}