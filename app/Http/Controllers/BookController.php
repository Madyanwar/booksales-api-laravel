<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = [
            ['title' => 'Laskar Pelangi', 'author' => 'Andrea Hirata'],
            ['title' => 'Negeri 5 Menara', 'author' => 'Ahmad Fuadi'],
            ['title' => 'Bumi Manusia', 'author' => 'Pramoedya Ananta Toer'],
        ];

        return view('books', compact('books'));
    }
}
