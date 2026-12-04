<?php
namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CategorySeeder::class);

        $user = User::firstOrCreate(
            ['email' => 'demo@touchgrass.test'],
            ['name' => 'Demo User', 'password' => Hash::make('password')]
        );

        $user->places()->firstOrCreate(['name' => 'Gunung Bromo'], [
            'category_id'    => Category::where('name', 'Gunung')->first()->id,
            'location'       => 'Probolinggo, Jawa Timur',
            'description'    => 'Menikmati sunrise dari Penanjakan.',
            'estimated_cost' => 1500000,
            'priority'       => 'tinggi',
            'status'         => 'wishlist',
        ]);

        $user->places()->firstOrCreate(['name' => 'Pantai Sawarna'], [
            'category_id'    => Category::where('name', 'Pantai')->first()->id,
            'location'       => 'Lebak, Banten',
            'estimated_cost' => 800000,
            'priority'       => 'sedang',
            'status'         => 'wishlist',
        ]);
    }
}