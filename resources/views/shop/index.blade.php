<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>فروشگاه</title>
    @vite('resources/js/app.js')
</head>
<body>
<header class="header">
    <a href="/" class="logo">🛍️ فروشگاه</a>
    <button class="menu-toggle" onclick="document.querySelector('nav').classList.toggle('open')">
        ☰
    </button>
    <nav>
        <ul>
            <li><a href="/">خانه</a></li>
            <li><a href="/shop">محصولات</a></li>
            <li><a href="/cart">سبد خرید</a></li>
            <li><a href="/contact">تماس با ما</a></li>
        </ul>
    </nav>
</header>


<main class="container">
    <div class="products">
        @foreach($products as $product)
            <div class="product">
                <a href="{{ route('shop.products.show', $product->id) }}" class="product-link">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    @endif
                    <h2 class="product-title">{{ $product->name }}</h2>
                    <p class="price">{{ number_format($product->price) }} تومان</p>
                </a>


                <form action=#>
                    @csrf
                    <button type="submit" class="add-to-cart-btn">
                         افزودن به سبد خرید
                    </button>
                </form>
            </div>
        @endforeach
    </div>
</main>

</body>
</html>
