@extends('layouts.app')

@section('title', 'My Addresses - Grocery Store')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/front/profile.css') }}">
@endpush

@section('content')
<div class="container">
    <div class="profile-page">
        <h1 class="profile-title">📍 My Addresses</h1>

        <div class="profile-grid">
            <!-- Sidebar -->
            <aside class="profile-sidebar">
                <div class="profile-avatar-section">
                    <div class="profile-avatar"><i class="fas fa-user"></i></div>
                    <h3 class="profile-name">{{ Auth::user()->full_name }}</h3>
                </div>
                <nav class="profile-nav">
                    <a href="/profile" class="profile-nav-item"><i class="fas fa-user"></i> Personal Info</a>
                    <a href="/profile/addresses" class="profile-nav-item active"><i class="fas fa-map-marker-alt"></i> Addresses</a>
                    <a href="/orders" class="profile-nav-item"><i class="fas fa-box"></i> My Orders</a>
                </nav>
            </aside>

            <!-- Content -->
            <div class="profile-content">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;">
                    <h2 class="profile-section-title" style="margin-bottom:0;">Saved Addresses</h2>
                    <button onclick="showAddForm()" class="filter-btn" style="width:auto;">
                        <i class="fas fa-plus"></i> Add New
                    </button>
                </div>

                <div id="addressesList">
                    <p style="color:var(--text-muted);">Loading addresses...</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    async function loadAddresses() {
        try {
            const response = await fetch('/api/addresses', {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                }
            });
            const result = await response.json();
            
            if (result.success && result.data) {
                const addresses = Array.isArray(result.data) ? result.data : result.data.data || [];
                
                if (addresses.length === 0) {
                    document.getElementById('addressesList').innerHTML = '<p style="color:var(--text-muted);">No addresses found.</p>';
                    return;
                }

                document.getElementById('addressesList').innerHTML = addresses.map(addr => `
                    <div class="address-card">
                        <div>
                            <strong style="color:#fff;">${addr.label} ${addr.is_default ? '<span class="address-default-badge">Default</span>' : ''}</strong>
                            <p style="color:var(--text-muted);font-size:0.875rem;margin-top:0.25rem;">
                                ${addr.full_name}<br>
                                ${addr.street_address}, ${addr.city}<br>
                                ${addr.phone}
                            </p>
                        </div>
                        <button onclick="deleteAddress(${addr.id})" style="color:var(--danger);background:none;border:none;cursor:pointer;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                `).join('');
            }
        } catch (e) {
            console.error(e);
        }
    }

    async function deleteAddress(id) {
        if (!confirm('Delete this address?')) return;
        await fetch(`/api/addresses/${id}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            }
        });
        loadAddresses();
    }

    loadAddresses();
</script>
@endpush
