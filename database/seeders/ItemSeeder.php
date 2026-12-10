<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Notebook', 'price' => 3.5, 'stock' => 40],
            ['name' => 'Pen', 'price' => 1.25, 'stock' => 100],
            ['name' => 'Backpack', 'price' => 18.9, 'stock' => 12],
            ['name' => 'Calculator', 'price' => 9.75, 'stock' => 20],
            ['name' => 'Desk Lamp', 'price' => 14, 'stock' => 8],
            ['name' => 'Eraser', 'price' => 0.5, 'stock' => 75],
        ];

        // Match on the name, so running the seeder twice does not duplicate items.
        foreach ($items as $item) {
            Item::updateOrCreate(['name' => $item['name']], $item);
        }
    }
}
