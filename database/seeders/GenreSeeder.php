<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    Genre::create([
        'name' => 'Action',
        'description' => 'Genre yang menekankan pada adegan aksi, pertempuran, dan kecepatan.'
    ]);

    Genre::create([
        'name' => 'Romance',
        'description' => 'Genre yang menekankan pada hubungan romantis dan cinta.'
    ]);

    Genre::create([
        'name' => 'Fantasy',
        'description' => 'Genre yang mengeksplorasi imajinasi dan dunia yang tidak nyata.'
    ]);
    Genre::create([
        'name' => 'Science Fiction',
        'description' => 'Genre yang berfokus pada teknologi canggih, luar angkasa, dan masa depan.'
    ]);
    Genre::create([
        'name' => 'Thriller',
        'description' => 'Genre yang dirancang untuk memprovokasi kegembiraan, ketegangan, dan kecemasan audiens.'
    ]);
}

}
