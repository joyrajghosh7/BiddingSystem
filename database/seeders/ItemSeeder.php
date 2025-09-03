<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;
use Illuminate\Support\Str;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => 'iPhone 13 Pro',
                'description' => 'Great condition, 128GB.',
                'starting_price' => 45000,
                'ends_at' => now()->addDays(3),
                'image_path' => 'images/iphone.jpg',
            ],
            [
                'title' => 'Gaming Laptop',
                'description' => 'RTX graphics, 16GB RAM.',
                'starting_price' => 85000,
                'ends_at' => now()->addDays(2),
                'image_path' => 'images/laptop.jpg',
            ],
            [
                'title' => 'Wireless Headphones',
                'description' => 'Noise-cancelling, almost new.',
                'starting_price' => 6000,
                'ends_at' => now()->addDay(),
                'image_path' => 'images/headphones.jpg',
            ],
        ];

        foreach ($items as $i) {
            Item::create([
                'title'          => $i['title'],
                'slug'           => Str::slug($i['title']).'-'.Str::random(10),
                'description'    => $i['description'],
                'starting_price' => $i['starting_price'],
                'current_price'  => null,
                'ends_at'        => $i['ends_at'],
                'status'         => 'active',
                'image_path'     => $i['image_path'],
            ]);
        }
    }
}
