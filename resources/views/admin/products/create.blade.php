<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>ایجاد محصول جدید</title>
    @vite('resources/js/app.js')
</head>
<body>

<div class="admin-container">
    <header class="admin-header">
        <h1>➕ افزودن محصول جدید</h1>
        <a href="{{ route('products.index') }}" class="btn btn-primary">⬅️ بازگشت به لیست</a>
    </header>

    <div class="form-wrapper">
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="admin-form">
            @csrf

            <div class="form-group">
                <label for="name">نام محصول:</label>
                <input type="text" id="name" name="name" required>
            </div>

            <div class="form-group">
                <label for="price">قیمت:</label>
                <input type="number" id="price" name="price" required>
            </div>

            <div class="form-group">
                <label for="stock">موجودی:</label>
                <input type="number" id="stock" name="stock" required>
            </div>

            <div class="form-group">
                <label for="description">توضیحات:</label>
                <textarea id="description" name="description" rows="4"></textarea>
            </div>

            <div class="form-group">
                <label for="image">عکس محصول:</label>
                <input type="file" id="image" name="image" accept="image/*">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">✔️ ثبت محصول</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
