<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with(['author', 'genre'])->get(); 

        return  response() -> json([
            "succes" => true,
            "massage" => "Get All Resouce",
            "data" => $books
        ], 200);

    }
    //  public function store(Request $request)
    // {
    //     $request->validate([
    //         'title' => 'required|string|max:255',
    //         'publication_year' => 'required|integer',
    //         'genre_id' => 'required|exists:genres,id',
    //         'author_id' => 'required|exists:authors,id',
    //     ]);

    //     $book = Book::create([
    //         'title' => $request->title,
    //         'publication_year' => $request->publication_year,
    //         'genre_id' => $request->genre_id,
    //         'author_id' => $request->author_id,
    //     ]);

    //     return response()->json([
    //         "success" => true,
    //         "message" => "Book Created Successfully",
    //         "data" => $book
    //     ], 201);
    // }
}
