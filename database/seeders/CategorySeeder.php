<?php
namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Gunung',      'description' => 'Pendakian dan puncak gunung'],
            ['name' => 'Pantai',      'description' => 'Pantai dan wisata bahari'],
            ['name' => 'Air Terjun',  'description' => 'Curug dan air terjun'],
            ['name' => 'Danau',       'description' => 'Danau dan telaga'],
            ['name' => 'Hutan',       'description' => 'Hutan dan taman nasional'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['name' => $category['name']], $category);
        }
    }
}