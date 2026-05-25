<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Протеїни', 'slug' => 'protein', 'icon' => 'bi-cup-straw', 'description' => 'Сироватковий, казеїн, ізолят'],
            ['name' => 'Гейнери', 'slug' => 'gainer', 'icon' => 'bi-droplet-fill', 'description' => 'Для набору мʼязової маси'],
            ['name' => 'Амінокислоти', 'slug' => 'amino', 'icon' => 'bi-capsule', 'description' => 'BCAA, EAA, глютамін'],
            ['name' => 'Креатин', 'slug' => 'creatine', 'icon' => 'bi-lightning-fill', 'description' => 'Для сили та витривалості'],
            ['name' => 'Вітаміни', 'slug' => 'vitamins', 'icon' => 'bi-heart-pulse', 'description' => 'Комплекси та мінерали'],
            ['name' => 'Передтренувальні', 'slug' => 'preworkout', 'icon' => 'bi-fire', 'description' => 'Енергія перед тренуванням'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
