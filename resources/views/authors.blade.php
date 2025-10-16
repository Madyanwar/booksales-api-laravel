<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Penulis (Authors)</title>
</head>
<body>
    <h1>Daftar Penulis (Authors)</h1>

    @foreach ($authors as $author)
    <div style="border: 1px solid #ddd; padding: 10px; margin-bottom: 15px;">
        <h2>{{ $author->name }}</h2>
        <ul>
            <li>ID: {{ $author->id }}</li>
            <li>Asal Negara: {{ $author->country }}</li>
        </ul>
    </div>
    @endforeach

</body>
</html>