@extends('layouts.app')

@section('title', 'Shopping Cart - Grocery Store')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/front/cart.css') }}">
@endpush

@section('content')
<div class="container">
    <div class="cart-page">
        <h1 class="cart-title">🛒 Shopping Cart</h1>

        @if(isset($cart) && $cart && $cart->items->isNotEmpty())
            <div class="cart-grid">
                <div class="cart-items">
                    @foreach($cart->items as $item)
                    <div class="cart-item" data-item-id="{{ $item->id }}">
                        <div class="cart-item-image">
                            @if($item->meal && $item->meal->image_url)
                                <img src="{{ $item->meal->image_url }}" alt="{{ $item->meal->title }}" onerror="this.innerHTML='<div style=width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:#64748b;font-size:2rem;><i class=fas fa-shopping-basket></i></div>'">
                            @else
                                <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:#64748b;font-size:2rem;">
                                    <i class="fas fa-shopping-basket"></i>
                                </div>
                            @endif
                        </div>
                        <div class="cart-item-info">
                            <h3 class="cart-item-title">{{ $item->meal->title ?? 'Product' }}</h3>
                            <p class="cart-item-brand">{{ $item->meal->category->name ?? '' }}</p>
                            <div class="cart-item-bottom">
                                <span class="cart-item-price">${{ number_format($item->subtotal, 2) }}</span>
                                <div class="cart-item-actions">
                                    <div class="quantity-selector" style="height:2.5rem;">
                                        <button type="button" class="qty-btn" style="width:2rem;height:2.5rem;" onclick="updateCartItem('{{ $item->id }}', -1, {{ $item->quantity }})">-</button>
                                        <span class="qty-value" id="qty-{{ $item->id }}" style="width:3rem;height:2.5rem;display:flex;align-items:center;justify-content:center;background:#1e293b;color:#fff;font-weight:600;">{{ $item->quantity }}</span>
                                        <button type="button" class="qty-btn" style="width:2rem;height:2.5rem;" onclick="updateCartItem('{{ $item->id }}', 1, {{ $item->quantity }})">+</button>
                                    </div>
                                    <button onclick="removeCartItem('{{ $item->id }}')" class="btn-remove">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="cart-summary">
                    <h3 class="summary-title">Order Summary</h3>
                    <div class="summary-row"><span>Subtotal</span><span>${{ number_format($cart->subtotal, 2) }}</span></div>
                    <div class="summary-row"><span>Tax (10%)</span><span>${{ number_format($cart->tax, 2) }}</span></div>
                    @if($cart->discount > 0)
                    <div class="summary-row" style="color:#10b981;"><span>Discount</span><span>-${{ number_format($cart->discount, 2) }}</span></div>
                    @endif
                    <div class="summary-total"><span>Total</span><span class="total-amount">${{ number_format($cart->total, 2) }}</span></div>
                    <a href="{{ route('checkout') }}" class="btn-checkout"><i class="fas fa-lock"></i> Proceed to Checkout</a>
                </div>
            </div>
        @else
            <div class="empty-cart" style="text-align:center;padding:4rem 2rem;">
                <div style="font-size:5rem;margin-bottom:1rem;">🛒</div>
                <h2 style="color:#fff;font-size:1.25rem;margin-bottom:0.5rem;">Your cart is empty</h2>
                <p style="color:#94a3b8;margin-bottom:1.5rem;">Looks like you haven't added anything to your cart yet.</p>
                <a href="{{ route('products.index') }}" class="filter-btn" style="display:inline-flex;width:auto;">Start Shopping</a>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    const csrf = document.querySelector('meta[name="csrf-token"]').content;

    async function updateCartItem(itemId, change, currentQty) {
        const newQty = currentQty + change;
        if (newQty < 1) return removeCartItem(itemId);
        
        try {
            const res = await fetch(`/api/cart/items/${itemId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ quantity: newQty })
            });
            if (res.ok) location.reload();
        } catch (e) {
            console.error(e);
        }
    }

    async function removeCartItem(itemId) {
        if (!confirm('Remove this item?')) return;
        try {
            const res = await fetch(`/api/cart/items/${itemId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                }
            });
            if (res.ok) location.reload();
        } catch (e) {
            console.error(e);
        }
    }
</script>
@endpush
