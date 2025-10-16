<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buku</title>
</head>
<body>
    <h1>Daftar Buku</h1>
    <ul>
        @foreach ($books as $book)
            <li>
                <strong>Judul:</strong> {{ $book->title }} ({{ $book->publication_year }})<br>
                <strong>Penulis:</strong> {{ $book->author->name }}<br>
                <strong>Genre:</strong> {{ $book->genre->name }}
            </li>
            <hr>
        @endforeach
    </ul>
</body>
</html>
