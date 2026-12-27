<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['Croissant', 'Butter Croissant', 18000, 'Croissant renyah berlapis dengan aroma butter.'],
            ['Bread', 'Fresh Bread', 15000, 'Roti lembut untuk menemani pagi.'],
            ['Cake', 'Chocolate Cake', 35000, 'Kue cokelat manis dan lembut.'],
            ['Croissant', 'Almond Croissant', 22000, 'Croissant renyah dengan taburan almond.'],
            ['Bread', 'Roti Cokelat', 12000, 'Roti empuk berisi cokelat lumer.'],
            ['Cake', 'Cheese Cake', 38000, 'Kue keju lembut dan gurih.'],
            ['Cookies', 'Choco Chip Cookies', 10000, 'Kukis renyah penuh choco chip.'],
        ];

        foreach ($products as [$category, $name, $price, $description]) {
            $product = Product::firstOrCreate(['name' => $name], [
                'category_id' => Category::where('name', $category)->value('id'),
                'price' => $price,
                'stock' => 10,
            ]);

            if (! $product->description) {
                $product->update(['description' => $description]);
            }
        }
    }
}
