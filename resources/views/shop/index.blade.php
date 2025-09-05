<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shop</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .products { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .product { border: 1px solid #ccc; padding: 15px; border-radius: 8px; }
        .product h2 { font-size: 18px; margin-bottom: 10px; }
        .price { color: green; font-weight: bold; }
    </style>
</head>
<body>
<h1>لیست محصولات</h1>
<div class="products">
    @foreach($products as $product)
        <div class="product">
            <h2>{{ $product->name }}</h2>
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" width="200" alt="{{ $product->name }}">
            @endif
            <p>{{ $product->description }}</p>
            <p class="price">{{ $product->price }} تومان</p>
            <p>موجودی: {{ $product->stock }}</p>
        </div>

    @endforeach
</div>
</body>
</html>
