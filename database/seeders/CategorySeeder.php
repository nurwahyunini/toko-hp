<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Smartphone',
                'description' => 'Berbagai pilihan smartphone terbaru dari brand ternama dunia.',
            ],
            [
                'name' => 'Tablet',
                'description' => 'Tablet untuk produktivitas dan hiburan dengan layar lebar.',
            ],
            [
                'name' => 'Casing & Cover',
                'description' => 'Pelindung HP stylish dari berbagai bahan dan desain.',
            ],
            [
                'name' => 'Charger & Kabel',
                'description' => 'Charger original dan kabel berkualitas untuk pengisian cepat.',
            ],
            [
                'name' => 'Earphone & Headset',
                'description' => 'Earphone dan headset dengan kualitas suara jernih.',
            ],
            [
                'name' => 'Power Bank',
                'description' => 'Power bank kapasitas besar untuk daya tahan lebih lama.',
            ],
            [
                'name' => 'Tempered Glass',
                'description' => 'Pelindung layar anti gores untuk semua tipe HP.',
            ],
            [
                'name' => 'Memory Card',
                'description' => 'Kartu memori untuk memperluas kapasitas penyimpanan.',
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => Str::slug($category['name'])],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'is_active' => true,
                ]
            );
        }
    }
}
