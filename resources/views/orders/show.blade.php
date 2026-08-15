@extends('layouts.app')

@section('title', 'Order Details - Grocery Store')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/front/orders.css') }}">
    <link rel="stylesheet" href="{{ asset('css/front/cart.css') }}">
@endpush

@section('content')
<div class="container">
    <div class="orders-page">
        <a href="/orders" style="color:var(--accent);margin-bottom:1rem;display:inline-block;">← Back to Orders</a>
        
        <div id="orderDetail">
            <p style="color:var(--text-muted);text-align:center;padding:2rem;">Loading order details...</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const orderId = window.location.pathname.split('/').pop();

    async function loadOrderDetail() {
        try {
            const response = await fetch(`/api/orders/${orderId}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                }
            });
            const result = await response.json();
            
            if (result.success && result.data) {
                const order = result.data;
                const statusClass = `status-${order.status}`;
                
                document.getElementById('orderDetail').innerHTML = `
                    <div class="order-card">
                        <div class="order-header">
                            <div>
                                <h1 class="order-number" style="font-size:1.25rem;">Order #${order.order_number}</h1>
                                <span class="order-date">${new Date(order.created_at).toLocaleString()}</span>
                            </div>
                            <span class="order-status ${statusClass}">${order.status.replace(/_/g, ' ').toUpperCase()}</span>
                        </div>
                        
                        <h3 style="color:#fff;margin:1.5rem 0 1rem;">Tracking</h3>
                        <div class="tracking-steps">
                            ${['placed', 'processing', 'shipping', 'out_for_delivery', 'delivered'].map((status, index) => {
                                const completed = ['placed', 'processing', 'shipping', 'out_for_delivery', 'delivered'].indexOf(order.status) >= index;
                                return `
                                    <div class="tracking-step">
                                        <div class="step-circle ${completed ? 'completed' : ''}">
                                            ${completed ? '<i class="fas fa-check"></i>' : index + 1}
                                        </div>
                                        <span class="step-label ${completed ? 'completed' : ''}">${status.replace(/_/g, ' ').toUpperCase()}</span>
                                    </div>`;
                            }).join('')}
                        </div>

                        <h3 style="color:#fff;margin:1.5rem 0 1rem;">Items</h3>
                        <div class="cart-items">
                            ${(order.items || []).map(item => `
                                <div class="cart-item">
                                    <div class="cart-item-image">
                                        ${item.meal?.image_url 
                                            ? `<img src="/storage/${item.meal.image_url}" alt="${item.meal.title}">`
                                            : `<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:var(--text-muted);"><i class="fas fa-image"></i></div>`}
                                    </div>
                                    <div class="cart-item-info">
                                        <h3 class="cart-item-title">${item.meal?.title || 'Item'}</h3>
                                        <p class="cart-item-brand">Qty: ${item.quantity}</p>
                                        <span class="cart-item-price">$${parseFloat(item.subtotal).toFixed(2)}</span>
                                    </div>
                                </div>
                            `).join('')}
                        </div>

                        <div class="cart-summary" style="margin-top:1.5rem;position:static;">
                            <div class="summary-row"><span>Subtotal</span><span>$${parseFloat(order.subtotal).toFixed(2)}</span></div>
                            <div class="summary-row"><span>Tax</span><span>$${parseFloat(order.tax).toFixed(2)}</span></div>
                            <div class="summary-row"><span>Shipping</span><span>$${parseFloat(order.shipping_fee || 0).toFixed(2)}</span></div>
                            <div class="summary-total"><span>Total</span><span class="total-amount">$${parseFloat(order.total).toFixed(2)}</span></div>
                        </div>
                    </div>`;
            }
        } catch (e) {
            document.getElementById('orderDetail').innerHTML = '<p style="color:var(--danger);text-align:center;">Failed to load order details.</p>';
        }
    }

    loadOrderDetail();
</script>
@endpush
