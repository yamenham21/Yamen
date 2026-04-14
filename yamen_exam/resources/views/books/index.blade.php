<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book</title>
</head>
<body>
<a href="/create">Add Book</a>
@auth
<div style="display:flex; justify-content:flex-end; margin-bottom:15px;">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit"
            style="background:red;color:white;padding:8px 12px;border:none;cursor:pointer;">
            تسجيل خروج
        </button>
    </form>
</div>
@endauth
<table border="1" cellpadding="10">
    <tr>
        <th>title</th>
        <th>author</th>
        <th>year</th>
        <th>*</th>
    </tr>

    @foreach($books as $book)
    <tr>
        <td>{{ $book->title }}</td>
        <td>{{ $book->author }}</td>
        <td>{{ $book->year_published }}</td>
        <td>
            <a href="/{{ $book->id }}/edit">Edit</a>

            <form action="/{{ $book->id }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
</body>
</html>