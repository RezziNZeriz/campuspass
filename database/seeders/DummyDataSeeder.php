<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Item;
use App\Models\Category;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;

class DummyDataSeeder extends Seeder
{
    public function run()
    {
        $user = User::create([
            'full_name' => 'Ahmad Fulan',
            'email' => 'ahmad@mhs.univ.ac.id',
            'password' => Hash::make('password123'),
            'phone' => '6281234567890',
            'campus_name' => 'Universitas Negeri Medan',
        ]);

        $user2 = User::create([
            'full_name' => 'Siti Aisyah',
            'email' => 'siti@mhs.univ.ac.id',
            'password' => Hash::make('password123'),
            'phone' => '6289876543210',
            'campus_name' => 'Universitas Negeri Medan',
        ]);

        $categories = Category::all();
        if($categories->count() == 0) return;

        // Images are already downloaded to public/uploads/dummy1.jpg and dummy2.jpg via CURL.

        Item::create([
            'user_id' => $user->id,
            'category_id' => $categories[0]->id,
            'title' => 'Buku Kalkulus Purcell Edisi 9',
            'description' => 'Buku masih sangat layak pakai. Halaman lengkap tidak ada yang robek.',
            'price' => 75000,
            'image' => 'dummy1.jpg',
            'status' => 'available'
        ]);

        Item::create([
            'user_id' => $user2->id,
            'category_id' => $categories[1]->id,
            'title' => 'Jas Laboratorium FMIPA Ukuran L',
            'description' => 'Dihibahkan jas lab MIPA ukuran L. Masih putih bersih.',
            'price' => 0,
            'image' => 'dummy2.jpg',
            'status' => 'available'
        ]);
        
        Item::create([
            'user_id' => $user->id,
            'category_id' => $categories[2]->id,
            'title' => 'Kalkulator Casio Scientific',
            'description' => 'Kalkulator Casio FX-991EX. Baterai baru diganti.',
            'price' => 120000,
            'image' => 'dummy1.jpg',
            'status' => 'available'
        ]);
    }
}
