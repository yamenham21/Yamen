<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit</title>
</head>
<body>
<h1>Edit Book</h1>

<form action="/{{ $book->id }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="title" value="{{ $book->title }}"><br><br>
    <input type="text" name="author" value="{{ $book->author }}"><br><br>
    <input type="number" name="year_published" value="{{ $book->year_published }}"><br><br>

    <button type="submit">update</button>
</form>
</body>
</html>