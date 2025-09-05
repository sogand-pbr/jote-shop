<form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label>نام محصول:</label>
    <input type="text" name="name" value="{{ $product->name }}"><br><br>

    <label>قیمت:</label>
    <input type="text" name="price" value="{{ $product->price }}"><br><br>

    <label>موجودی:</label>
    <input type="number" name="stock" value="{{ $product->stock }}"><br><br>

    <label>توضیحات:</label>
    <textarea name="description">{{ $product->description }}</textarea><br><br>

    <label>عکس:</label>
    @if($product->image)
        <img src="{{ asset('storage/' . $product->image) }}" width="100"><br>
    @endif
    <input type="file" name="image"><br><br>

    <button type="submit">ویرایش</button>
</form>
