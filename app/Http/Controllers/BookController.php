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

    public function show($id)
    {
        $book = Book::with(['genre', 'author'])->find($id);
        if (!$book) {
            return response()->json([
                "success" => false,
                "message" => "Book not found"
            ], 404);
        }
        return response()->json([
            "success" => true,
            "message" => "Get Book by ID",
            "data" => $book
        ], 200);
    }
     public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'publication_year' => 'required|integer',
            'genre_id' => 'required|exists:genres,id',
            'author_id' => 'required|exists:authors,id',
        ]);

        $book = Book::create([
            'title' => $request->title,
            'publication_year' => $request->publication_year,
            'genre_id' => $request->genre_id,
            'author_id' => $request->author_id,
        ]);

        return response()->json([
            "success" => true,
            "message" => "Book Created Successfully",
            "data" => $book
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json([
                "success" => false,
                "message" => "Book not found"
            ], 404);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'publication_year' => 'required|integer',
            'genre_id' => 'required|exists:genres,id',
            'author_id' => 'required|exists:authors,id',
        ]);

        $book->update($request->only(['title','publication_year','genre_id','author_id']));

        return response()->json([
            "success" => true,
            "message" => "Book Updated Successfully",
            "data" => $book
        ], 200);
    }

    public function destroy($id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json([
                "success" => false,
                "message" => "Book not found"
            ], 404);
        }

        $book->delete();

        return response()->json([
            "success" => true,
            "message" => "Book Deleted Successfully"
        ], 200);
    }
    
}
