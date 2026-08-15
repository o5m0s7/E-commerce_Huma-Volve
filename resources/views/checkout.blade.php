@extends('layouts.app')

@section('title', 'Checkout - Grocery Store')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/front/checkout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/front/cart.css') }}">
@endpush

@section('content')
<div class="container">
    <div class="checkout-page">
        <h1 class="checkout-title">💳 Checkout</h1>

        <form id="checkoutForm" onsubmit="placeOrder(event)">
            <div class="checkout-grid">
                
                <!-- Left Column -->
                <div>
                    <!-- Delivery Type -->
                    <div class="checkout-section">
                        <h3 class="section-title"><i class="fas fa-truck"></i> Delivery Method</h3>
                        <div class="delivery-options">
                            <label class="delivery-option selected" id="deliveryOption">
                                <input type="radio" name="delivery_type" value="delivery" checked style="display:none;">
                                <div class="delivery-icon"><i class="fas fa-truck"></i></div>
                                <div class="delivery-label">Home Delivery</div>
                                <p style="color:var(--text-muted);font-size:0.75rem;margin-top:0.25rem;">Delivered to your door</p>
                            </label>
                            <label class="delivery-option" id="pickupOption">
                                <input type="radio" name="delivery_type" value="pickup" style="display:none;">
                                <div class="delivery-icon"><i class="fas fa-store"></i></div>
                                <div class="delivery-label">Store Pickup</div>
                                <p style="color:var(--text-muted);font-size:0.75rem;margin-top:0.25rem;">Pick up from our store</p>
                            </label>
                        </div>
                    </div>

                    <!-- Delivery Address -->
                    <div class="checkout-section" id="addressSection">
                        <h3 class="section-title"><i class="fas fa-map-marker-alt"></i> Delivery Address</h3>
                        <div id="addressList">
                            @if(isset($addresses) && $addresses->isNotEmpty())
                                @foreach($addresses as $address)
                                <label class="payment-method" style="margin-bottom:0.5rem;">
                                    <input type="radio" name="address_id" value="{{ $address->id }}" 
                                           {{ $address->is_default ? 'checked' : '' }} class="filter-radio">
                                    <div>
                                        <strong style="color:#fff;">{{ $address->label }}</strong>
                                        <p style="font-size:0.8125rem;color:var(--text-muted);">{{ $address->full_address }}</p>
                                    </div>
                                </label>
                                @endforeach
                            @else
                                <p style="color:var(--text-muted);">No addresses found. Please add an address in your profile.</p>
                            @endif
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="checkout-section">
                        <h3 class="section-title"><i class="fas fa-credit-card"></i> Payment Method</h3>
                        <div class="payment-methods">
                            <label class="payment-method selected">
                                <input type="radio" name="payment_method" value="cash_on_delivery" checked class="filter-radio">
                                <i class="fas fa-money-bill-wave" style="color:var(--success);"></i>
                                <span>Cash on Delivery</span>
                            </label>
                            <label class="payment-method">
                                <input type="radio" name="payment_method" value="card" class="filter-radio">
                                <i class="fas fa-credit-card" style="color:var(--info);"></i>
                                <span>Credit/Debit Card</span>
                            </label>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="checkout-section">
                        <h3 class="section-title"><i class="fas fa-sticky-note"></i> Order Notes</h3>
                        <textarea name="notes" rows="3" class="form-input" placeholder="Any special instructions for your order..." style="resize:vertical;"></textarea>
                    </div>
                </div>

                <!-- Right Column - Order Summary -->
                <div class="order-summary">
                    <div class="cart-summary">
                        <h3 class="summary-title">Order Summary</h3>
                        <div id="checkoutItems">
                            <!-- Filled by JS -->
                        </div>
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span id="checkoutSubtotal">$0.00</span>
                        </div>
                        <div class="summary-row">
                            <span>Shipping</span>
                            <span id="checkoutShipping">$0.00</span>
                        </div>
                        <div class="summary-row">
                            <span>Tax</span>
                            <span id="checkoutTax">$0.00</span>
                        </div>
                        <div class="summary-total">
                            <span>Total</span>
                            <span class="total-amount" id="checkoutTotal">$0.00</span>
                        </div>
                        <button type="submit" class="btn-place-order">
                            <i class="fas fa-lock"></i> Place Order
                        </button>
                    </div>
                </div>

            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Toggle delivery/pickup
    document.querySelectorAll('.delivery-option').forEach(option => {
        option.addEventListener('click', function() {
            document.querySelectorAll('.delivery-option').forEach(o => o.classList.remove('selected'));
            this.classList.add('selected');
            this.querySelector('input').checked = true;
            
            const addressSection = document.getElementById('addressSection');
            addressSection.style.display = this.querySelector('input').value === 'pickup' ? 'none' : 'block';
        });
    });

    // Toggle payment method
    document.querySelectorAll('.payment-method').forEach(method => {
        method.addEventListener('click', function() {
            document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('selected'));
            this.classList.add('selected');
            this.querySelector('input').checked = true;
        });
    });

    // Place order
    async function placeOrder(e) {
        e.preventDefault();
        const form = document.getElementById('checkoutForm');
        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        try {
            const response = await fetch('/api/orders', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();
            
            if (result.success) {
                alert('Order placed successfully!');
                window.location.href = '/orders';
            } else {
                alert(result.message || 'Failed to place order');
            }
        } catch (error) {
            alert('An error occurred. Please try again.');
        }
    }

    // Load cart summary
    async function loadCartSummary() {
        try {
            const response = await fetch('/api/cart', {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                }
            });
            const result = await response.json();
            
            if (result.success && result.data) {
                const cart = result.data;
                document.getElementById('checkoutSubtotal').textContent = '$' + parseFloat(cart.subtotal).toFixed(2);
                document.getElementById('checkoutTax').textContent = '$' + parseFloat(cart.tax).toFixed(2);
                document.getElementById('checkoutShipping').textContent = '$' + parseFloat(cart.shipping_fee || 0).toFixed(2);
                document.getElementById('checkoutTotal').textContent = '$' + parseFloat(cart.total_with_shipping || cart.total).toFixed(2);

                let itemsHtml = '';
                if (cart.items) {
                    cart.items.forEach(item => {
                        itemsHtml += `
                            <div class="summary-row" style="font-size:0.8125rem;">
                                <span>${item.meal?.title || 'Item'} x${item.quantity}</span>
                                <span>$${parseFloat(item.subtotal).toFixed(2)}</span>
                            </div>`;
                    });
                }
                document.getElementById('checkoutItems').innerHTML = itemsHtml;
            }
        } catch (e) {
            console.error(e);
        }
    }

    loadCartSummary();
</script>
@endpush
