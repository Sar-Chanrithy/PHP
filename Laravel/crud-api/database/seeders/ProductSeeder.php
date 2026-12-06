<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Wireless Mouse',             'price' => 19.99,  'stock' => 50, 'image' => 'products/mouse.jpg',        'description' => 'Ergonomic wireless mouse with USB receiver'],
            ['name' => 'Mechanical Keyboard',        'price' => 79.90,  'stock' => 25, 'image' => 'products/keyboard.jpg',     'description' => 'RGB mechanical keyboard with blue switches'],
            ['name' => 'USB-C Hub',                  'price' => 34.50,  'stock' => 40, 'image' => 'products/usb-hub.jpg',      'description' => '7-in-1 USB-C hub with HDMI and card reader'],
            ['name' => 'Noise-Canceling Headphones', 'price' => 149.99, 'stock' => 12, 'image' => 'products/headphones.jpg',   'description' => 'Over-ear Bluetooth headphones with active noise cancellation'],
            ['name' => 'Webcam 1080p',               'price' => 45.00,  'stock' => 30, 'image' => 'products/webcam.jpg',       'description' => 'Full HD webcam with built-in microphone'],
            ['name' => 'Portable SSD 1TB',           'price' => 99.99,  'stock' => 18, 'image' => 'products/ssd.jpg',          'description' => 'Fast external SSD with USB 3.2 support'],
            ['name' => 'Laptop Stand',               'price' => 24.99,  'stock' => 60, 'image' => 'products/laptop-stand.jpg', 'description' => 'Adjustable aluminum laptop stand'],
            ['name' => 'Bluetooth Speaker',          'price' => 39.99,  'stock' => 35, 'image' => 'products/speaker.jpg',      'description' => 'Waterproof portable speaker with 12h battery'],
            ['name' => 'Gaming Monitor 24"',         'price' => 189.00, 'stock' => 10, 'image' => 'products/monitor.jpg',      'description' => '144Hz Full HD gaming monitor'],
            ['name' => 'Smart LED Desk Lamp',        'price' => 44.50,  'stock' => 30, 'image' => 'products/desk-lamp.jpg',    'description' => 'Dimmable LED lamp with touch control'],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}