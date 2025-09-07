<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>پنل مدیریت محصولات</title>
    @vite('resources/js/app.js')
</head>
<body>

<div class="admin-container">
    <header class="admin-header">
        <h1>📦 مدیریت محصولات</h1>
        <a href="{{ route('products.create') }}" class="btn btn-primary">➕ افزودن محصول جدید</a>
    </header>

    <div class="table-wrapper">
        <table class="admin-table">
            <thead>
            <tr>
                <th>عکس</th>
                <th>نام</th>
                <th>قیمت</th>
                <th>موجودی</th>
                <th>عملیات</th>
            </tr>
            </thead>
            <tbody>
            @foreach($products as $product)
                <tr>
                    <td>
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" class="product-thumb" alt="{{ $product->name }}">
                        @endif
                    </td>
                    <td>{{ $product->name }}</td>
                    <td>{{ number_format($product->price) }} تومان</td>
                    <td>{{ $product->stock }}</td>
                    <td class="actions">
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-edit">✏️ ویرایش</a>
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-delete">🗑️ حذف</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
