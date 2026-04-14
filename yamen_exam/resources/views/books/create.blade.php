<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add book</title>
</head>
<body>
<h1> Add Book</h1>

<form action="/" method="POST">
    @csrf

    <input type="text" name="title" placeholder="bood addres"><br><br>
    <input type="text" name="author" placeholder="auther"><br><br>
    <input type="number" name="year_published" placeholder="year"><br><br>

    <button type="submit">save</button>
</form> 
</body>
</html>