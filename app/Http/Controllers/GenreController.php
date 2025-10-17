<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;

use function Pest\Laravel\json;
class GenreController extends Controller
{
    public function index() {
        $genres = Genre::all();

        return  response() -> json([
            "succes" => true,
            "massage" => "Get All Resouce",
            "data" => $genres
        ], 200);
    }
    public function store(Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
    ]);

    $genre = Genre::create([
        'name' => $request->name,
        'description' => $request->description,
    ]);

    return response()->json([
        "success" => true,
        "message" => "Genre Created Successfully",
        "data" => $genre
    ], 200);
}

}