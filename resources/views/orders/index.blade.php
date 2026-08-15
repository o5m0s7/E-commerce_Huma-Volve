@extends('layouts.app')

@section('title', 'My Orders - Grocery Store')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/front/orders.css') }}">
@endpush

@section('content')
<div class="container">
    <div class="orders-page">
        <h1 class="orders-title">📦 My Orders</h1>

        @if(isset($orders) && $orders->isNotEmpty())
            @foreach($orders as $order)
            <div class="order-card">
                <div class="order-header">
                    <div>
                        <span class="order-number">#{{ $order->order_number }}</span>
                        <span class="order-date">{{ $order->created_at->format('M d, Y') }}</span>
                    </div>
                    <span class="order-status status-{{ $order->status }}">{{ strtoupper(str_replace('_', ' ', $order->status)) }}</span>
                </div>
                <div class="order-footer">
                    <span class="order-total">${{ number_format($order->total, 2) }}</span>
                    <a href="{{ route('orders.show', $order) }}" class="btn-track">View Details →</a>
                </div>
            </div>
            @endforeach
            
            <div style="margin-top:2rem;">
                {{ $orders->links() }}
            </div>
        @else
            <div style="text-align:center;padding:4rem 2rem;">
                <div style="font-size:5rem;margin-bottom:1rem;">📦</div>
                <h2 style="color:#fff;font-size:1.25rem;margin-bottom:0.5rem;">No orders yet</h2>
                <p style="color:#94a3b8;margin-bottom:1.5rem;">Start shopping and place your first order!</p>
                <a href="{{ route('products.index') }}" style="display:inline-flex;width:auto;padding:0.75rem 1.5rem;background:#f59e0b;color:#000;border-radius:0.5rem;font-weight:600;">Browse Products</a>
            </div>
        @endif
    </div>
</div>
@endsection
