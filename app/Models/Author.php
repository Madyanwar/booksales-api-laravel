<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    protected $table = 'authors';

    // Kolom yang bisa diisi massal
    protected $fillable = ['name', 'country'];
}
