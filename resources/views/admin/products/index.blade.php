<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>پنل مدیریت محصولات</title>
</head>
<body>
<h1>لیست محصولات</h1>
<a href="{{ route('products.create') }}">➕ افزودن محصول جدید</a>
<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>عکس</th>
        <th>نام</th>
        <th>قیمت</th>
        <th>موجودی</th>
        <th>عملیات</th>
    </tr>
    @foreach($products as $product)
        <tr>
            <td>
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" width="80">
                @endif
            </td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->price }} تومان</td>
            <td>{{ $product->stock }}</td>
            <td>
                <a href="{{ route('products.edit', $product->id) }}">✏️ ویرایش</a> |
                <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">🗑️ حذف</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
</body>
</html>
