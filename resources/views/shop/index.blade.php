<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>فروشگاه</title>
    @vite('resources/js/app.js')
</head>
<body>

<header>
    لیست محصولات
</header>

<main class="container">
    <div class="products">
        @foreach($products as $product)
            <div class="product">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                @endif

                <h2>{{ $product->name }}</h2>
                <p>{{ $product->description }}</p>
                <p class="price">{{ number_format($product->price) }} تومان</p>
                <p>موجودی: {{ $product->stock }}</p>
                <a href="#" class="btn">افزودن به سبد</a>
            </div>
        @endforeach
    </div>
</main>

</body>
</html>
