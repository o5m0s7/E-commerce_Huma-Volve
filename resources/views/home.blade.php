@extends('layouts.app')

@section('title', 'Grocery Store - Fresh Groceries Delivered')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/front/home.css') }}">
@endpush

@section('content')
<div class="container" style="padding: 2rem 0;">
    
    <!-- Hero Section -->
    <div class="hero">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <div class="hero-text">
                <h1 class="hero-title">Fresh Groceries <br><span>Delivered to You</span></h1>
                <p class="hero-description">Get fresh fruits, vegetables, dairy and more delivered to your doorstep in minutes.</p>
                <a href="{{ route('products.index') }}" class="hero-btn"><i class="fas fa-shopping-basket"></i> Shop Now</a>
            </div>
            <div class="hero-icon"><i class="fas fa-shopping-basket"></i></div>
        </div>
    </div>

    <!-- Offers -->
    @if(isset($activeOffers) && $activeOffers->isNotEmpty())
    <div class="section">
        <div class="section-header"><h2 class="section-title">🔥 Special Offers</h2></div>
        <div class="offers-grid">
            @foreach($activeOffers as $offer)
            <div class="offer-card">
                <div class="offer-header">
                    <h3 class="offer-title">{{ $offer->title }}</h3>
                    <span class="offer-value">{{ $offer->type === 'percentage' ? $offer->discount_value.'% OFF' : '$'.$offer->discount_value.' OFF' }}</span>
                </div>
                <p class="offer-description">{{ $offer->description }}</p>
                <div class="offer-footer">
                    <code class="offer-code">{{ $offer->code }}</code>
                    <span class="offer-expiry">Ends {{ $offer->end_date?->format('M d') }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Categories -->
    @if(isset($categories) && $categories->isNotEmpty())
    <div class="section">
        <div class="section-header"><h2 class="section-title">📂 Shop by Category</h2></div>
        <div class="categories-grid">
            @foreach($categories as $category)
            <a href="{{ route('categories.show', $category) }}" class="category-card">
                <div class="category-icon"><i class="fas fa-shopping-bag"></i></div>
                <h3 class="category-name">{{ $category->name }}</h3>
                <p class="category-count">{{ $category->meals_count }} items</p>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Featured Products -->
    @if(isset($featuredProducts) && $featuredProducts->isNotEmpty())
    <div class="section">
        <div class="section-header">
            <h2 class="section-title">⭐ Featured Products</h2>
            <a href="{{ route('products.index') }}" class="view-all-link">View All →</a>
        </div>
        <div class="products-grid">
            @foreach($featuredProducts as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
    @endif

    <!-- New Products -->
    @if(isset($newProducts) && $newProducts->isNotEmpty())
    <div class="section">
        <div class="section-header">
            <h2 class="section-title">🆕 New Arrivals</h2>
            <a href="{{ route('products.index', ['sort' => 'latest']) }}" class="view-all-link">View All →</a>
        </div>
        <div class="products-grid">
            @foreach($newProducts as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection
