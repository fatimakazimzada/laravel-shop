<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
</head>

<body style="font-family:Arial;">

<h2>Add Product</h2>

<form action="/products/store" method="POST" enctype="multipart/form-data">
    @csrf

    <input type="text" name="name" placeholder="Name"><br><br>

    <input type="number" name="price" placeholder="Price"><br><br>

    <textarea name="description" placeholder="Description"></textarea><br><br>

    <input type="file" name="image"><br><br>

    <button type="submit">Save</button>
</form>

</body>
</html>