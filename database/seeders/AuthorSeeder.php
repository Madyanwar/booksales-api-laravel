<?php

namespace Database\Seeders;

use App\Models\Author;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Author::create([
            'name' => 'J.K. Rowling',
            'country' => 'Indonesia.',
        ]);

        Author::create([
            'name' => 'Stephen King',
            'country' => 'Indonesia.',
        ]);

        Author::create([
            'name' => 'Tere Liye',
            'country' => 'Indonesia.',
        ]);

        Author::create(['name' => 'Agatha Christie', 'country' => 'indonesia']);
        Author::create(['name' => 'Andrea Hirata', 'country' => 'Indonesia']);
    }
}
