<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoryProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Electronics Category with Products
        $electronics = Category::create([
            'name' => 'Electronics',
            'description' => 'Electronic devices and gadgets'
        ]);

        Product::create([
            'name' => 'Laptop HP',
            'description' => 'High performance laptop with 16GB RAM',
            'price' => 5000,
            'category_id' => $electronics->id
        ]);

        Product::create([
            'name' => 'iPhone 15 Pro',
            'description' => 'Latest iPhone with A17 chip',
            'price' => 8000,
            'category_id' => $electronics->id
        ]);

        Product::create([
            'name' => 'Samsung Galaxy S24',
            'description' => 'Android flagship phone',
            'price' => 6500,
            'category_id' => $electronics->id
        ]);

        // Create Clothing Category with Products
        $clothing = Category::create([
            'name' => 'Clothing',
            'description' => 'Fashion and apparel'
        ]);

        Product::create([
            'name' => 'T-Shirt',
            'description' => 'Cotton comfortable t-shirt',
            'price' => 150,
            'category_id' => $clothing->id
        ]);

        Product::create([
            'name' => 'Jeans',
            'description' => 'Blue denim jeans',
            'price' => 350,
            'category_id' => $clothing->id
        ]);

        Product::create([
            'name' => 'Jacket',
            'description' => 'Winter leather jacket',
            'price' => 800,
            'category_id' => $clothing->id
        ]);

        // Create Books Category with Products
        $books = Category::create([
            'name' => 'Books',
            'description' => 'Books and educational materials'
        ]);

        Product::create([
            'name' => 'Laravel Guide',
            'description' => 'Complete guide to Laravel framework',
            'price' => 250,
            'category_id' => $books->id
        ]);

        Product::create([
            'name' => 'Clean Code',
            'description' => 'A handbook of agile software craftsmanship',
            'price' => 300,
            'category_id' => $books->id
        ]);

        Product::create([
            'name' => 'Design Patterns',
            'description' => 'Elements of reusable object-oriented software',
            'price' => 280,
            'category_id' => $books->id
        ]);

        // Create Home & Kitchen Category with Products
        $homeKitchen = Category::create([
            'name' => 'Home & Kitchen',
            'description' => 'Home appliances and kitchen tools'
        ]);

        Product::create([
            'name' => 'Blender',
            'description' => 'High-speed blender for smoothies',
            'price' => 450,
            'category_id' => $homeKitchen->id
        ]);

        Product::create([
            'name' => 'Coffee Maker',
            'description' => 'Automatic coffee machine',
            'price' => 650,
            'category_id' => $homeKitchen->id
        ]);

        Product::create([
            'name' => 'Kitchen Knife Set',
            'description' => 'Professional 10-piece knife set',
            'price' => 550,
            'category_id' => $homeKitchen->id
        ]);

        // Create Sports Category with Products
        $sports = Category::create([
            'name' => 'Sports',
            'description' => 'Sports equipment and accessories'
        ]);

        Product::create([
            'name' => 'Football',
            'description' => 'Official size football',
            'price' => 200,
            'category_id' => $sports->id
        ]);

        Product::create([
            'name' => 'Running Shoes',
            'description' => 'Professional running shoes',
            'price' => 750,
            'category_id' => $sports->id
        ]);

        Product::create([
            'name' => 'Yoga Mat',
            'description' => 'Non-slip yoga mat',
            'price' => 180,
            'category_id' => $sports->id
        ]);
    }
}
