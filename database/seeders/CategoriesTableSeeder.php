<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategoriesTableSeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Kopi', 'description' => 'Berbagai jenis kopi pilihan dari biji berkualitas'],
            ['name' => 'Non-Kopi', 'description' => 'Minuman segar tanpa kopi untuk semua usia'],
            ['name' => 'Makanan Ringan', 'description' => 'Camilan lezat teman ngopi'],
            ['name' => 'Makanan Berat', 'description' => 'Hidangan utama yang mengenyangkan'],
            ['name' => 'Dessert', 'description' => 'Pencuci mulut yang manis dan menggoda'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}