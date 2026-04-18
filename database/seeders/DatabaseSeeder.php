<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create default admin
        Admin::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        // Create categories
        $categories = [
            ['name' => 'Indicators', 'icon' => 'graph-up'],
            ['name' => 'Expert Advisors', 'icon' => 'robot'],
            ['name' => 'Templates', 'icon' => 'file-earmark'],
            ['name' => 'Scripts', 'icon' => 'code'],
            ['name' => 'Libraries', 'icon' => 'book'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // Create sample products
        $products = [
            [
                'name' => 'Premium Trend Indicator',
                'price' => 49.99,
                'category_id' => 1,
                'description' => 'Advanced trend detection indicator with multiple timeframes support.',
                'image' => 'https://images.unsplash.com/photo-1611974765270-ca1258634369?w=400',
                'rating' => 4.5,
                'reviews' => 128,
                'downloads' => 1543,
                'file_size' => '2.5 MB',
                'file_type' => 'EX4/EX5',
                'featured' => true,
            ],
            [
                'name' => 'Scalping EA Pro',
                'price' => 99.99,
                'category_id' => 2,
                'description' => 'Automated scalping expert advisor with risk management.',
                'image' => 'https://images.unsplash.com/photo-1642543492481-44e81e3914a7?w=400',
                'rating' => 4.8,
                'reviews' => 89,
                'downloads' => 987,
                'file_size' => '5.1 MB',
                'file_type' => 'EX4/EX5',
                'bestseller' => true,
            ],
            [
                'name' => 'Trading Dashboard Template',
                'price' => 29.99,
                'category_id' => 3,
                'description' => 'Professional trading dashboard template for MT4/MT5.',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=400',
                'rating' => 4.2,
                'reviews' => 45,
                'downloads' => 567,
                'file_size' => '1.8 MB',
                'file_type' => 'TPL',
            ],
            [
                'name' => 'Risk Calculator Script',
                'price' => 19.99,
                'category_id' => 4,
                'description' => 'Calculate position size and risk with one click.',
                'image' => 'https://images.unsplash.com/photo-1639762681485-074b7f938ba0?w=400',
                'rating' => 4.6,
                'reviews' => 234,
                'downloads' => 2156,
                'file_size' => '500 KB',
                'file_type' => 'MQ4/MQ5',
                'featured' => true,
            ],
            [
                'name' => 'Support Resistance Library',
                'price' => 39.99,
                'category_id' => 5,
                'description' => 'Comprehensive support and resistance detection library.',
                'image' => 'https://images.unsplash.com/photo-1590283603385-17ffb3a7f29f?w=400',
                'rating' => 4.4,
                'reviews' => 67,
                'downloads' => 789,
                'file_size' => '3.2 MB',
                'file_type' => 'DLL',
            ],
            [
                'name' => 'Breakout Indicator',
                'price' => 34.99,
                'category_id' => 1,
                'description' => 'Detect breakouts with advanced filtering algorithms.',
                'image' => 'https://images.unsplash.com/photo-1611974765270-ca1258634369?w=400',
                'rating' => 4.3,
                'reviews' => 156,
                'downloads' => 1234,
                'file_size' => '1.5 MB',
                'file_type' => 'EX4/EX5',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
