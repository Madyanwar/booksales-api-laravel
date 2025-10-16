<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pastikan Author dengan ID ini sudah ada di database
        
        Book::create([
            'title' => 'Harry Potter dan Batu Bertuah',
            'genre_id' => 3, // Fantasy
            'author_id' => 1, // J.K. Rowling
            'publication_year' => 1997,
        ]);
        
        Book::create([
            'title' => 'It',
            'genre_id' => 3, // Horror/Fantasy (asumsi Fantasy id=3)
            'author_id' => 2, // Stephen King
            'publication_year' => 1986,
        ]);
        
        Book::create([
            'title' => 'Rembulan Tenggelam di Wajahmu',
            'genre_id' => 2, // Romance
            'author_id' => 3, // Tere Liye
            'publication_year' => 2006,
        ]);
        
        // Tambahkan minimal 5 data Book
        Book::create([
            'title' => 'Pembunuhan di Orient Express',
            'genre_id' => 1, // Action/Mystery (asumsi Action id=1)
            'author_id' => 4, // Agatha Christie
            'publication_year' => 1934,
        ]);
        
        Book::create([
            'title' => 'Laskar Pelangi',
            'genre_id' => 2, // Romance/Drama (asumsi Romance id=2)
            'author_id' => 5, // Andrea Hirata
            'publication_year' => 2005,
        ]);
    }
}
