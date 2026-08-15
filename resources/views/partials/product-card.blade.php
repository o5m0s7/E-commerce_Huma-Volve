<div class="product-card">
    <a href="{{ route('products.show', $product) }}" class="product-image">
        @if($product->image_url)
            <img src="{{ $product->image_url }}" alt="{{ $product->title }}" onerror="this.innerHTML='<div class=product-image-placeholder><i class=fas fa-shopping-basket></i></div>'">
        @else
            <div class="product-image-placeholder"><i class="fas fa-shopping-basket"></i></div>
        @endif
        @if($product->discount_price)
            <span class="product-badge badge-discount">-{{ round((($product->price - $product->discount_price) / $product->price) * 100) }}%</span>
        @endif
        @if($product->is_featured)
            <span class="product-badge badge-featured">Featured</span>
        @endif
    </a>
    <div class="product-info">
        <a href="{{ route('products.show', $product) }}" class="product-title">{{ $product->title }}</a>
        <p class="product-brand">{{ $product->brand ?? $product->category?->name }}</p>
        <div class="product-rating">
            <div class="stars">
                @for($i = 1; $i <= 5; $i++)
                    <i class="fas fa-star{{ $i <= round($product->rating) ? '' : '-empty' }}"></i>
                @endfor
            </div>
            <span class="rating-count">({{ $product->rating_count }})</span>
        </div>
        <div class="product-bottom">
            <div class="product-price">
                @if($product->discount_price)
                    <span class="current-price">${{ number_format($product->discount_price, 2) }}</span>
                    <span class="original-price">${{ number_format($product->price, 2) }}</span>
                @else
                    <span class="normal-price">${{ number_format($product->price, 2) }}</span>
                @endif
            </div>
            <div style="display:flex; gap:8px;">
                <button data-fav-meal="{{ $product->id }}"
                        onclick="toggleFavorite({{ $product->id }})"
                        class="btn-favorite"
                        style="width:2.5rem; height:2.5rem; border-radius:50%; background:#1e293b; border:1px solid #374151; color:#94a3b8; cursor:pointer; font-size:1rem;">
                    <i class="far fa-heart"></i>
                </button>
                @if($product->isInStock())
                    <button onclick="addToCart({{ $product->id }})" class="btn-add-to-cart">
                        <i class="fas fa-plus"></i>
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>
