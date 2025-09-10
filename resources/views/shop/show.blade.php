<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>{{ $product->name }}</title>
    @vite('resources/js/app.js')
</head>
<body>

<div class="product-page">
    <div class="product-image">
        @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
        @endif
    </div>

    <div class="product-details">
        <h1>{{ $product->name }}</h1>
        <p class="price">{{ number_format($product->price) }} تومان</p>
        <p class="stock">موجودی: {{ $product->stock }}</p>
        <p class="description">{{ $product->description }}</p>

        <button class="btn btn-accent">🛒 افزودن به سبد خرید</button>
    </div>
</div>

</body>
</html>
