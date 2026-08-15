@extends('layouts.app')

@section('title', 'My Favorites - Grocery Store')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/front/favorites.css') }}">
@endpush

@section('content')
<div class="container">
    <div class="favorites-page">
        <h1 class="favorites-title">❤️ My Favorites</h1>

        @if($favorites->isEmpty())
            <div class="favorites-empty">
                <div class="favorites-empty-icon">❤️</div>
                <h2 class="empty-title">No favorites yet</h2>
                <p class="empty-description">Start adding products to your favorites!</p>
                <a href="{{ route('products.index') }}" class="filter-btn" style="display:inline-flex;width:auto;">Browse Products</a>
            </div>
        @else
            <div class="favorites-grid">
                @foreach($favorites as $fav)
                    @php $product = $fav->meal; @endphp
                    @if($product)
                        <div class="product-card" data-meal-id="{{ $product->id }}">
                            <a href="{{ route('products.show', $product) }}" class="product-image">
                                @if($product->image_url)
                                    <img src="{{ $product->image_url }}" alt="{{ $product->title }}">
                                @else
                                    <div class="product-image-placeholder"><i class="fas fa-shopping-basket"></i></div>
                                @endif
                            </a>
                            <div class="product-info">
                                <a href="{{ route('products.show', $product) }}" class="product-title">{{ $product->title }}</a>
                                <div class="product-bottom" style="margin-top:0.5rem;">
                                    <div class="product-price">
                                        @if($product->discount_price)
                                            <span class="current-price">${{ number_format($product->discount_price, 2) }}</span>
                                        @else
                                            <span class="normal-price">${{ number_format($product->price, 2) }}</span>
                                        @endif
                                    </div>
                                    <div style="display:flex;gap:8px;">
                                        <button onclick="toggleFavorite({{ $product->id }})" class="btn-favorite-{{ $product->id }}" style="width:2.5rem;height:2.5rem;border-radius:50%;background:#1e293b;border:1px solid #ef4444;color:#ef4444;cursor:pointer;font-size:1rem;">
                                            <i class="fas fa-heart"></i>
                                        </button>
                                        <button onclick="addToCart({{ $product->id }})" class="btn-add-to-cart">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
