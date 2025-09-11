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


<main class="products-section">
    <div class="products-grid">
        @forelse($products ?? [] as $product)
            <article class="product-card" data-product-id="{{ $product['id'] ?? $loop->index }}">
                <div class="product-image-container">
                    <img src="{{ $product['image'] ?? 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400&h=300&fit=crop' }}"
                         alt="{{ $product['name'] ?? 'Product Image' }}"
                         class="product-image"
                         loading="lazy">
                    <div class="product-overlay">
                        <button class="quick-view-btn">Quick View</button>
                    </div>
                </div>

                <div class="product-info">
                    <h3 class="product-name">{{ $product['name'] ?? 'Sample Product' }}</h3>
                    <p class="product-description">{{ $product['description'] ?? 'Premium quality product with exceptional features.' }}</p>
                    <div class="product-price-container">
                        @if(isset($product['original_price']) && $product['original_price'] > ($product['price'] ?? 0))
                            <span class="original-price">${{ number_format($product['original_price'], 2) }}</span>
                        @endif
                        <span class="current-price">${{ number_format($product['price'] ?? 99.99, 2) }}</span>
                    </div>
                    <button class="add-to-cart-btn">
                        <span class="btn-text">Add to Cart</span>
                        <span class="btn-icon">→</span>
                    </button>
                </div>
            </article>
        @empty
            <!-- Sample Products for Demo -->
            @php
                $sampleProducts = [
                    [
                        'name' => 'Wireless Headphones',
                        'price' => 149.99,
                        'original_price' => 199.99,
                        'description' => 'Premium noise-cancelling wireless headphones with 30-hour battery life.',
                        'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&h=300&fit=crop'
                    ],
                    [
                        'name' => 'Smart Watch',
                        'price' => 299.99,
                        'description' => 'Advanced fitness tracking with heart rate monitor and GPS.',
                        'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400&h=300&fit=crop'
                    ],
                    [
                        'name' => 'Laptop Stand',
                        'price' => 79.99,
                        'original_price' => 99.99,
                        'description' => 'Ergonomic aluminum laptop stand with adjustable height.',
                        'image' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=400&h=300&fit=crop'
                    ],
                    [
                        'name' => 'Bluetooth Speaker',
                        'price' => 89.99,
                        'description' => 'Portable waterproof speaker with 360° sound technology.',
                        'image' => 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=400&h=300&fit=crop'
                    ],
                    [
                        'name' => 'Wireless Mouse',
                        'price' => 59.99,
                        'description' => 'Precision wireless mouse with ergonomic design.',
                        'image' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=400&h=300&fit=crop'
                    ],
                    [
                        'name' => 'Phone Case',
                        'price' => 24.99,
                        'original_price' => 34.99,
                        'description' => 'Ultra-slim protective case with wireless charging support.',
                        'image' => 'https://images.unsplash.com/photo-1556656793-08538906a9f8?w=400&h=300&fit=crop'
                    ]
                ];
            @endphp

            @foreach($sampleProducts as $product)
                <article class="product-card" data-product-id="{{ $loop->index }}">
                    <div class="product-image-container">
                        <img src="{{ $product['image'] }}"
                             alt="{{ $product['name'] }}"
                             class="product-image"
                             loading="lazy">
                        <div class="product-overlay">
                            <button class="quick-view-btn">Quick View</button>
                        </div>
                    </div>

                    <div class="product-info">
                        <h3 class="product-name">{{ $product['name'] }}</h3>
                        <p class="product-description">{{ $product['description'] }}</p>
                        <div class="product-price-container">
                            @if(isset($product['original_price']))
                                <span class="original-price">${{ number_format($product['original_price'], 2) }}</span>
                            @endif
                            <span class="current-price">${{ number_format($product['price'], 2) }}</span>
                        </div>
                        <button class="add-to-cart-btn">
                            <span class="btn-text">Add to Cart</span>
                            <span class="btn-icon">→</span>
                        </button>
                    </div>
                </article>
            @endforeach
        @endforelse
    </div>
</main>

<script>
    // Add interactive functionality
    document.addEventListener('DOMContentLoaded', function() {
        // Product card hover effects
        const productCards = document.querySelectorAll('.product-card');

        productCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-8px) scale(1.02)';
            });

            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });

        // Add to cart button functionality
        const addToCartBtns = document.querySelectorAll('.add-to-cart-btn');

        addToCartBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const productCard = this.closest('.product-card');
                const productName = productCard.querySelector('.product-name').textContent;

                // Add loading state
                this.style.background = '#4CAF50';
                this.querySelector('.btn-text').textContent = 'Added!';

                // Reset after 2 seconds
                setTimeout(() => {
                    this.style.background = '';
                    this.querySelector('.btn-text').textContent = 'Add to Cart';
                }, 2000);

                console.log(Added ${productName} to cart);
            });
        });

        // Quick view functionality
        const quickViewBtns = document.querySelectorAll('.quick-view-btn');

        quickViewBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const productCard = this.closest('.product-card');
                const productName = productCard.querySelector('.product-name').textContent;
                console.log(Quick view for ${productName});
                // Add your quick view modal logic here
            });
        });
    });
</script>
</body>
</html>
