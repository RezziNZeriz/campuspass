<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Buku & Modul', 'icon' => 'fas fa-book'],
            ['name' => 'Perlengkapan Lab', 'icon' => 'fas fa-flask'],
            ['name' => 'Elektronik', 'icon' => 'fas fa-laptop'],
            ['name' => 'Perabot Asrama', 'icon' => 'fas fa-couch'],
            ['name' => 'Lainnya', 'icon' => 'fas fa-ellipsis-h'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
