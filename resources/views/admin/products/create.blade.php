<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>ایجاد محصول جدید</title>
</head>
<body>
<h1>افزودن محصول جدید</h1>
<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <label>نام محصول:</label>
    <input type="text" name="name"><br><br>

    <label>قیمت:</label>
    <input type="text" name="price"><br><br>

    <label>موجودی:</label>
    <input type="number" name="stock"><br><br>

    <label>توضیحات:</label>
    <textarea name="description"></textarea><br><br>

    <label>عکس:</label>
    <input type="file" name="image"><br><br>

    <button type="submit">ثبت</button>
</form>
</body>
</html>
