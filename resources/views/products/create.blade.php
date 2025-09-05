<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="text" name="name" placeholder="نام محصول">
    <input type="text" name="price" placeholder="قیمت">
    <input type="file" name="image">
    <button type="submit">ثبت</button>
</form>
