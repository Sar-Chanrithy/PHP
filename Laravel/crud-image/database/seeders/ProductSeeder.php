<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            ['Notebook', 5.99, 30, 'A lined notebook for everyday notes.'],
            ['Blue Pen', 1.50, 100, 'A smooth-writing blue ballpoint pen.'],
            ['Pencil', 0.75, 80, 'A classic pencil for writing and drawing.'],
            ['Eraser', 0.99, 60, 'A soft eraser for pencil marks.'],
            ['Ruler', 2.25, 40, 'A 30 cm ruler for school or office.'],
            ['Backpack', 24.99, 15, 'A practical backpack for daily use.'],
            ['Water Bottle', 9.50, 25, 'A reusable bottle for your drinks.'],
            ['Desk Lamp', 19.99, 12, 'A compact lamp for your desk.'],
            ['Coffee Mug', 7.95, 20, 'A ceramic mug for hot drinks.'],
            ['Mouse Pad', 6.50, 35, 'A comfortable pad for your mouse.'],
        ];

        foreach ($products as [$name, $price, $stock, $description]) {
            $path = 'uploads/sample-'.Str::uuid().'.svg';
            $label = htmlspecialchars($name, ENT_QUOTES | ENT_XML1, 'UTF-8');
            $image = '<svg xmlns="http://www.w3.org/2000/svg" width="200" height="120" viewBox="0 0 200 120"><rect width="200" height="120" fill="#e2e8f0"/><text x="100" y="65" text-anchor="middle" font-family="sans-serif" font-size="16" fill="#334155">'.$label.'</text></svg>';
            Storage::disk('public')->put($path, $image);

            Product::create(compact('name', 'price', 'stock', 'description') + ['image' => $path]);
        }
    }
}
