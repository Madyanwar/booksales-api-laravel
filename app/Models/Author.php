<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    public static function getAllAuthors()
    {
        return [
            ['id' => 1, 'name' => 'Andrea Hirata', 'country' => 'Indonesia'],
            ['id' => 2, 'name' => 'Tere Liye', 'country' => 'Indonesia'],
            ['id' => 3, 'name' => 'Ahmad Fuadi', 'country' => 'Indonesia'],
            ['id' => 4, 'name' => 'Pramoedya Ananta Toer', 'country' => 'Indonesia'],
            ['id' => 5, 'name' => 'Dee Lestari', 'country' => 'Indonesia'],
        ];
    }
}
