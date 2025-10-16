<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'publication_year', 'genre_id', 'author_id'];

    // Relasi Many-to-One: Banyak buku dimiliki satu Genre
    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }

    // Relasi Many-to-One: Banyak buku ditulis oleh satu Author
    public function author()
    {
        return $this->belongsTo(Author::class);
    }
}
