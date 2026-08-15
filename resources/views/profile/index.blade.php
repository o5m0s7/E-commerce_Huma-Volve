@extends('layouts.app')

@section('title', 'My Profile - Grocery Store')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/front/profile.css') }}">
@endpush

@section('content')
<div class="container">
    <div class="profile-page">
        <h1 class="profile-title">👤 My Profile</h1>

        <div class="profile-grid">
            <!-- Sidebar -->
            <aside class="profile-sidebar">
                <div class="profile-avatar-section">
                    <div class="profile-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <h3 class="profile-name">{{ Auth::user()->full_name }}</h3>
                    <p class="profile-email">{{ Auth::user()->email }}</p>
                </div>
                <nav class="profile-nav">
                    <a href="/profile" class="profile-nav-item active">
                        <i class="fas fa-user"></i> Personal Info
                    </a>
                    <a href="/profile/addresses" class="profile-nav-item">
                        <i class="fas fa-map-marker-alt"></i> Addresses
                    </a>
                    <a href="/orders" class="profile-nav-item">
                        <i class="fas fa-box"></i> My Orders
                    </a>
                    <a href="/favorites" class="profile-nav-item">
                        <i class="fas fa-heart"></i> Favorites
                    </a>
                    <form action="/logout" method="POST" style="margin-top:1rem;">
                        @csrf
                        <button type="submit" class="profile-nav-item" style="width:100%;color:var(--danger);">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </nav>
            </aside>

            <!-- Content -->
            <div class="profile-content">
                <h2 class="profile-section-title">Personal Information</h2>
                <form class="profile-form" onsubmit="updateProfile(event)">
                    <div class="profile-form-group">
                        <label class="form-label">First Name</label>
                        <input type="text" name="firstname" value="{{ Auth::user()->firstname }}" class="form-input">
                    </div>
                    <div class="profile-form-group">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="lastname" value="{{ Auth::user()->lastname }}" class="form-input">
                    </div>
                    <div class="profile-form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ Auth::user()->email }}" class="form-input">
                    </div>
                    <div class="profile-form-group">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" value="{{ Auth::user()->phone }}" class="form-input">
                    </div>
                    <div class="profile-form-group">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-input">
                            <option value="">Prefer not to say</option>
                            <option value="male" {{ Auth::user()->gender == 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ Auth::user()->gender == 'female' ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>
                    <div class="profile-form-group">
                        <label class="form-label">Birthday</label>
                        <input type="date" name="birthday" value="{{ Auth::user()->birthday?->format('Y-m-d') }}" class="form-input">
                    </div>
                    <button type="submit" class="btn-save">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    async function updateProfile(e) {
        e.preventDefault();
        const form = e.target;
        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        try {
            const response = await fetch('/api/profile/info', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: JSON.stringify(data)
            });
            const result = await response.json();
            alert(result.message || 'Profile updated!');
        } catch (error) {
            alert('Failed to update profile.');
        }
    }
</script>
@endpush
