<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Recipe;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Categories
        $mainCourse = Category::create([
            'name' => 'Makanan Utama',
            'slug' => 'makanan-utama'
        ]);

        $drink = Category::create([
            'name' => 'Minuman',
            'slug' => 'minuman'
        ]);

        $dessert = Category::create([
            'name' => 'Pencuci Mulut',
            'slug' => 'pencuci-mulut'
        ]);

        // 2. Create Menus
        // Rendang
        $rendang = Menu::create([
            'category_id' => $mainCourse->id,
            'name' => 'Rendang Daging Sapi',
            'description' => 'Daging sapi pilihan yang dimasak perlahan dengan santan dan rempah khas Minang hingga kering berwarna cokelat pekat.',
            'base_price' => 85000,
            'photo_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBGwRocyNHFKgGBbaBDfNRtYXoVFw0LQSo8D2ee4MNjorl4IjIcdqD-wJrb81HhLrifiRxmuUYgWuSFlLK2jrp3oIcl7Cid2giS5gOY4znqO-wChNJ-9FvY-ImtGhYiR479WT2cql4gyDDTqrX4J8CjWrLV1WfDsvewKgBqK-YtCNzqVxsXw0LF0PpKUr2z2F0nVnEpxJ0wdR8k4F9WTTIKNBnJSCHxXnzPVMBEgtu4l3G6y97hUY437nTeS1soRN008DtJKjb0na0',
            'is_active' => true,
            'discount_percentage' => 15,
            'discount_start_time' => '14:00:00',
            'discount_end_time' => '17:00:00',
        ]);

        // Sate Lilit
        $sateLilit = Menu::create([
            'category_id' => $mainCourse->id,
            'name' => 'Sate Lilit Ikan',
            'description' => 'Sate khas Bali yang terbuat dari cincangan ikan tenggiri yang dicampur parutan kelapa dan bumbu basa genep, dililitkan pada batang serai.',
            'base_price' => 65000,
            'photo_url' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=1200&q=80',
            'is_active' => true,
            'discount_percentage' => 0,
            'discount_start_time' => null,
            'discount_end_time' => null,
        ]);

        // Gudeg Jogja
        $gudeg = Menu::create([
            'category_id' => $mainCourse->id,
            'name' => 'Gudeg Jogja',
            'description' => 'Nangka muda (tewel) yang dimasak perlahan dengan daun jati, santan, dan gula jawa menghasilkan cita rasa manis gurih khas Yogyakarta.',
            'base_price' => 55000,
            'photo_url' => 'https://images.unsplash.com/photo-1625398407796-82650a8c135f?auto=format&fit=crop&w=1200&q=80',
            'is_active' => true,
            'discount_percentage' => 10,
            'discount_start_time' => '14:00:00',
            'discount_end_time' => '17:00:00',
        ]);

        // Es Dawet (Minuman)
        $dawet = Menu::create([
            'category_id' => $drink->id,
            'name' => 'Es Dawet Ayu',
            'description' => 'Minuman tradisional dengan cendol kenyal pandan, santan gurih, dan sirup gula merah asli ditambah es serut segar.',
            'base_price' => 25000,
            'photo_url' => 'https://images.unsplash.com/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=800&q=80',
            'is_active' => true,
            'discount_percentage' => 20,
            'discount_start_time' => '14:00:00',
            'discount_end_time' => '17:00:00',
        ]);

        // 3. Create Recipes
        // Rendang Recipe
        $recipeRendang = Recipe::create([
            'menu_id' => $rendang->id,
            'prep_time_minutes' => 270,
            'servings' => 8,
            'intensity' => 'High',
        ]);
        $recipeRendang->ingredients()->createMany([
            ['name' => 'Beef Chuck (Daging Sapi)', 'quantity' => '1000g'],
            ['name' => 'Santan Kental (Coconut Milk)', 'quantity' => '1000ml'],
            ['name' => 'Serai (Lemongrass)', 'quantity' => '2 batang'],
            ['name' => 'Daun Jeruk (Kaffir Lime Leaves)', 'quantity' => '5 lembar'],
        ]);
        $recipeRendang->steps()->createMany([
            ['step_number' => 1, 'instruction' => 'Haluskan bumbu halus lalu tumis bersama santan, serai, dan daun jeruk.'],
            ['step_number' => 2, 'instruction' => 'Masukkan daging sapi, aduk terus menerus hingga santan mengeluarkan minyak dan mengering cokelat gelap.'],
        ]);

        // Sate Lilit Recipe
        $recipeSate = Recipe::create([
            'menu_id' => $sateLilit->id,
            'prep_time_minutes' => 45,
            'servings' => 4,
            'intensity' => 'Medium',
        ]);
        $recipeSate->ingredients()->createMany([
            ['name' => 'Minced Fish (Ikan Cincang)', 'quantity' => '500g'],
            ['name' => 'Grated Coconut (Kelapa Parut)', 'quantity' => '100g'],
            ['name' => 'Lemongrass (Batang Serai)', 'quantity' => '12 batang'],
        ]);
        $recipeSate->steps()->createMany([
            ['step_number' => 1, 'instruction' => 'Haluskan bawang merah, bawang putih, kunyit, kemiri, dan cabai.'],
            ['step_number' => 2, 'instruction' => 'Campurkan cincangan ikan tenggiri, kelapa parut, santan, dan bumbu halus. Lilitkan adonan pada batang serai lalu panggang.'],
        ]);

        // Gudeg Recipe
        $recipeGudeg = Recipe::create([
            'menu_id' => $gudeg->id,
            'prep_time_minutes' => 360,
            'servings' => 10,
            'intensity' => 'Medium',
        ]);
        $recipeGudeg->ingredients()->createMany([
            ['name' => 'Young Jackfruit (Nangka Muda)', 'quantity' => '1kg'],
            ['name' => 'Coconut Milk (Santan)', 'quantity' => '1.5L'],
            ['name' => 'Teak Leaves (Daun Jati)', 'quantity' => '5 lembar'],
            ['name' => 'Palm Sugar (Gula Merah)', 'quantity' => '150g'],
            ['name' => 'Telur Rebus (Hard-boiled Eggs)', 'quantity' => '6 butir'],
        ]);
        $recipeGudeg->steps()->createMany([
            ['step_number' => 1, 'instruction' => 'Alasi panci dengan daun jati, masukkan nangka muda, telur rebus, bumbu halus, dan santan.'],
            ['step_number' => 2, 'instruction' => 'Rebus dengan api kecil selama beberapa jam hingga nangka menjadi empuk dan berwarna kemerahan gelap.'],
        ]);
    }
}
