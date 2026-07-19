<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Category;
use App\Models\Publisher;
use Illuminate\Database\Seeder;

class EbookSeeder extends Seeder
{
    public function run(): void
    {
        // Categories
        $categories = [
            'Fiksi',
            'Non-Fiksi',
            'Teknologi',
            'Bisnis',
            'Pendidikan',
            'Kesehatan',
            'Sejarah',
            'Filsafat',
        ];

        foreach ($categories as $name) {
            Category::firstOrCreate(['name' => $name]);
        }

        // Authors contoh
        $authors = [
            ['name' => 'Pramoedya Ananta Toer', 'bio' => 'Sastrawan Indonesia terkemuka.'],
            ['name' => 'Andrea Hirata', 'bio' => 'Penulis Laskar Pelangi.'],
            ['name' => 'Raditya Dika', 'bio' => 'Penulis dan komedian Indonesia.'],
        ];

        foreach ($authors as $author) {
            Author::firstOrCreate(['name' => $author['name']], $author);
        }

        // Publishers contoh
        $publishers = [
            ['name' => 'Gramedia Pustaka Utama', 'city' => 'Jakarta'],
            ['name' => 'Bentang Pustaka', 'city' => 'Yogyakarta'],
            ['name' => 'Mizan', 'city' => 'Bandung'],
        ];

        foreach ($publishers as $publisher) {
            Publisher::firstOrCreate(['name' => $publisher['name']], $publisher);
        }
    }
}
