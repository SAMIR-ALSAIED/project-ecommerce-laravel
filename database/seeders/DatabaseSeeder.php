<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();


        Category::create(['id'=>1,'name'=>'موبايلات','image'=>'1.jpg']);
        Category::create(['id'=>2,'name'=>'الالكترونات','image'=>'2.jpg']);
        Category::create(['id'=>3,'name'=>'سماعات','image'=>'3.jpg']);
        Category::create(['id'=>4,'name'=>'ساعات','image'=>'4.jpg']);
 
        
        Product::create([
            'name' => 'HP Pavilion Laptop',
            'description' => 'Powerful laptop for work and gaming',
            'price' => 13500,
            'image' => '1.jpg',
            'category_id' =>rand(1,4),

        ]);

        Product::create([
            'name' => 'Sony WH-1000XM5 Headphones',
            'description' => 'Noise cancelling wireless headphones',
            'price' => 2500,    
            'image' => '2.jpg',
            'category_id' =>rand(1,4),

        ]);

        Product::create([
            'name' => 'iPhone 15 Pro',
            'description' => 'Latest Apple iPhone with A17 chip',
            'price' => 38000,
            'image' => '3.jpg',
            'category_id' =>rand(1,4),

        ]);

        Product::create([
            'name' => 'Samsung Galaxy S24',
            'description' => 'Flagship smartphone with amazing performance',
            'price' => 35000,            
            'image' => '4.jpg',
            'category_id' =>rand(1,4),
        ]);
















        // $this->call(Category::class);
        // $this->call(Product::class);

        // User::factory(3)->create();
            // 'name' => 'Test User',
            // 'email' => 'test@example.com',
        // ]);


    }
}
