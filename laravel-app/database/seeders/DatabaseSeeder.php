<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Category::firstOrCreate(['slug' => 'bug'], ['name' => 'Ошибка']);
        Category::firstOrCreate(['slug' => 'question'], ['name' => 'Вопрос']);
        Category::firstOrCreate(['slug' => 'feature'], ['name' => 'Предложение']);
        Tag::firstOrCreate(['name' => 'urgent']);
        Tag::firstOrCreate(['name' => 'ui']);
        Tag::firstOrCreate(['name' => 'backend']);
    }
}
