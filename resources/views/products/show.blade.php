@extends('layouts.app')

@section('title', $meal->title . ' - Grocery Store')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/front/product-show.css') }}">
@endpush

@section('content')
<div class="container">
    <div class="product-detail">
        
        <div class="product-gallery">
            <div class="main-image">
                @if($meal->image_url)
                    <img src="{{ $meal->image_url }}" alt="{{ $meal->title }}">
                @else
                    <div class="main-image-placeholder"><i class="fas fa-shopping-basket"></i></div>
                @endif
            </div>
        </div>

        <div class="product-info-detail">
            @if($meal->category)
                <a href="{{ route('categories.show', $meal->category) }}" class="product-category-link">
                    {{ $meal->category->name }}
                </a>
            @endif

            <h1 class="product-title-detail">{{ $meal->title }}</h1>
            
            @if($meal->brand)
                <p class="product-brand-detail">Brand: {{ $meal->brand }}</p>
            @endif

            <div class="rating-detail">
                <div class="stars-large">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star{{ $i <= round($meal->rating) ? '' : '-empty' }}"></i>
                    @endfor
                </div>
                <span class="rating-text">{{ round($meal->rating, 1) }} ({{ $meal->rating_count }} reviews)</span>
            </div>

            <div class="price-detail">
                @if($meal->discount_price)
                    <span class="price-current">${{ number_format($meal->discount_price, 2) }}</span>
                    <span class="price-original">${{ number_format($meal->price, 2) }}</span>
                @else
                    <span class="price-normal-detail">${{ number_format($meal->price, 2) }}</span>
                @endif
            </div>

            @if($meal->description)
                <p class="product-description">{{ $meal->description }}</p>
            @endif

            @php
                $features = is_array($meal->features) ? $meal->features : (is_string($meal->features) ? json_decode($meal->features, true) : []);
            @endphp
            @if(!empty($features))
                <div class="product-features">
                    @foreach($features as $feature)
                        <span class="feature-tag">{{ $feature }}</span>
                    @endforeach
                </div>
            @endif

            <div class="stock-info">
                @if($meal->isInStock())
                    <i class="fas fa-check-circle stock-in"></i>
                    <span class="stock-in">In Stock ({{ $meal->stock_quantity }} available)</span>
                @else
                    <i class="fas fa-times-circle stock-out"></i>
                    <span class="stock-out">Out of Stock</span>
                @endif
            </div>

            @if($meal->isInStock())
                <div class="add-to-cart-section">
                    <div style="display:flex; align-items:center; border:1px solid #374151; border-radius:0.5rem; overflow:hidden;">
                        <button type="button" onclick="document.getElementById('quantity').stepDown()"
                                style="width:3rem; height:3rem; background:#334155; border:none; color:#fff; font-size:1.25rem; cursor:pointer;">−</button>
                        <input type="number" id="quantity" value="1" min="1" max="{{ $meal->stock_quantity }}"
                               style="width:4rem; height:3rem; background:#1e293b; border:none; border-left:1px solid #374151; border-right:1px solid #374151; color:#fff; text-align:center; font-size:1rem; font-weight:600;" readonly>
                        <button type="button" onclick="document.getElementById('quantity').stepUp()"
                                style="width:3rem; height:3rem; background:#334155; border:none; color:#fff; font-size:1.25rem; cursor:pointer;">+</button>
                    </div>
                    <button onclick="addToCart({{ $meal->id }}, document.getElementById('quantity').value)"
                            style="flex:1; height:3rem; background:#f59e0b; color:#000; border:none; border-radius:0.5rem; font-size:1rem; font-weight:600; cursor:pointer;">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                    </button>
                    <button data-fav-meal="{{ $meal->id }}"
                            onclick="toggleFavorite({{ $meal->id }})"
                            class="btn-favorite"
                            style="width:3rem; height:3rem; background:#1e293b; border:1px solid #374151; border-radius:0.5rem; color:#94a3b8; cursor:pointer; font-size:1.25rem;">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
            @endif
        </div>
    </div>

    @if($meal->reviews->isNotEmpty())
    <div class="reviews-section">
        <h2 class="reviews-title">Customer Reviews ({{ $meal->reviews->count() }})</h2>
        @foreach($meal->reviews as $review)
            <div class="review-card">
                <div class="review-header">
                    <div class="review-user">
                        <div class="review-avatar"><i class="fas fa-user"></i></div>
                        <span class="review-username">{{ $review->user?->full_name ?? 'Anonymous' }}</span>
                    </div>
                    <span class="review-date">{{ $review->created_at->diffForHumans() }}</span>
                </div>
                <p class="review-comment">{{ $review->comment }}</p>
            </div>
        @endforeach
    </div>
    @endif

    @if($relatedProducts->isNotEmpty())
    <div class="related-section">
        <div class="section-header"><h2 class="section-title">Related Products</h2></div>
        <div class="related-grid">
            @foreach($relatedProducts as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
function updateQty(change) {
    const input = document.getElementById('quantity');
    let value = parseInt(input.value) + change;
    if (value < 1) value = 1;
    if (value > {{ $meal->stock_quantity }}) value = {{ $meal->stock_quantity }};
    input.value = value;
}

async function addToCart(mealId, quantity) {
    try {
        const response = await fetch('/api/cart/items', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ meal_id: mealId, quantity: parseInt(quantity) })
        });
        const result = await response.json();
        if (result.success) {
            alert('Added to cart! ✅');
            location.reload();
        } else {
            alert(result.message || 'Failed to add to cart');
        }
    } catch (e) {
        alert('Please login to add items to cart');
        window.location.href = '/login';
    }
}
</script>
@endpush

