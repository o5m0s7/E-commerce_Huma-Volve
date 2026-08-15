@extends('layouts.app')

@section('title', isset($currentCategory) ? $currentCategory->name . ' - Grocery Store' : 'Products - Grocery Store')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/front/products.css') }}">
@endpush

@section('content')
<div class="container">
    <div class="products-page">
        
        <!-- Sidebar Filters -->
        <aside class="filters-sidebar" id="filtersSidebar">
            <h3 class="filter-title">Filters</h3>
            
            <!-- Categories -->
            <div class="filter-section">
                <h4 class="filter-title">Categories</h4>
                <div class="filter-list">
                    <label class="filter-item">
                        <input type="radio" name="category" value="" 
                            {{ !isset($currentCategory) ? 'checked' : '' }}
                            onchange="window.location='{{ route('products.index') }}'">
                        All Categories
                    </label>
                    @foreach($categories as $cat)
                    <label class="filter-item">
                        <input type="radio" name="category" value="{{ $cat->id }}" 
                            {{ isset($currentCategory) && $currentCategory->id == $cat->id ? 'checked' : '' }}
                            onchange="window.location='{{ route('categories.show', $cat) }}'">
                        {{ $cat->name }}
                    </label>
                    @endforeach
                </div>
            </div>

            <!-- Sort -->
            <div class="filter-section">
                <h4 class="filter-title">Sort By</h4>
                <div class="filter-list">
                    <label class="filter-item">
                        <input type="radio" name="sort" value="latest" {{ request('sort', 'latest') == 'latest' ? 'checked' : '' }} onchange="this.form.submit()"> Newest
                    </label>
                    <label class="filter-item">
                        <input type="radio" name="sort" value="price_asc" {{ request('sort') == 'price_asc' ? 'checked' : '' }} onchange="this.form.submit()"> Price: Low to High
                    </label>
                    <label class="filter-item">
                        <input type="radio" name="sort" value="price_desc" {{ request('sort') == 'price_desc' ? 'checked' : '' }} onchange="this.form.submit()"> Price: High to Low
                    </label>
                    <label class="filter-item">
                        <input type="radio" name="sort" value="rating" {{ request('sort') == 'rating' ? 'checked' : '' }} onchange="this.form.submit()"> Top Rated
                    </label>
                </div>
            </div>

            <a href="{{ route('products.index') }}" class="filter-btn filter-btn-outline" style="display:block;text-align:center;">Clear Filters</a>
        </aside>

        <!-- Products Grid -->
        <div>
            <form id="filterForm" action="{{ route('products.index') }}" method="GET">
                @if(request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif
                
                <div class="products-header">
                    <span class="products-count">{{ $products->total() }} products found</span>
                    <button type="button" class="mobile-filter-btn" onclick="document.getElementById('filtersSidebar').classList.toggle('active')">
                        <i class="fas fa-filter"></i> Filters
                    </button>
                </div>
            </form>

            @if($products->isEmpty())
                <div class="empty-state">
                    <div class="empty-icon"><i class="fas fa-search"></i></div>
                    <h3 class="empty-title">No products found</h3>
                    <p class="empty-description">Try adjusting your search or filters</p>
                    <a href="{{ route('products.index') }}" class="filter-btn" style="display:inline-flex; width:auto;">Clear Filters</a>
                </div>
            @else
                <div class="products-grid-page">
                    @foreach($products as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="pagination">
                    @if($products->onFirstPage())
                        <span class="pagination-item disabled"><i class="fas fa-chevron-left"></i></span>
                    @else
                        <a href="{{ $products->previousPageUrl() }}" class="pagination-item"><i class="fas fa-chevron-left"></i></a>
                    @endif

                    @foreach($products->getUrlRange(max(1, $products->currentPage() - 2), min($products->lastPage(), $products->currentPage() + 2)) as $page => $url)
                        <a href="{{ $url }}" class="pagination-item {{ $page == $products->currentPage() ? 'active' : '' }}">{{ $page }}</a>
                    @endforeach

                    @if($products->hasMorePages())
                        <a href="{{ $products->nextPageUrl() }}" class="pagination-item"><i class="fas fa-chevron-right"></i></a>
                    @else
                        <span class="pagination-item disabled"><i class="fas fa-chevron-right"></i></span>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
