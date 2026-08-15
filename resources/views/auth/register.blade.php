@extends('layouts.auth')

@section('title', 'Register - Grocery Store')

@section('content')
<div style="min-height:100vh;display:flex;align-items:center;justify-content:center;padding:2rem;">
    <div class="auth-card">
        
        <div class="auth-logo">
            <div class="auth-logo-icon"><i class="fas fa-shopping-basket"></i></div>
            <span style="font-size:1.25rem;font-weight:700;color:#fff;">Grocery<span style="color:#f59e0b;">Store</span></span>
        </div>

        <h1 style="font-size:1.5rem;font-weight:700;color:#fff;text-align:center;margin-bottom:0.5rem;">Create Account</h1>
        <p style="color:#94a3b8;text-align:center;margin-bottom:2rem;">Join us today</p>

        <form action="{{ route('register.submit') }}" method="POST" style="display:flex;flex-direction:column;gap:1rem;">
            @csrf
            
            <input type="text" name="username" value="{{ old('username') }}" required placeholder="Username"
                   style="width:100%;padding:0.75rem;background:#334155;border:1px solid #374151;border-radius:0.5rem;color:#fff;outline:none;">
            
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                <input type="text" name="firstname" value="{{ old('firstname') }}" required placeholder="First Name"
                       style="padding:0.75rem;background:#334155;border:1px solid #374151;border-radius:0.5rem;color:#fff;outline:none;">
                <input type="text" name="lastname" value="{{ old('lastname') }}" required placeholder="Last Name"
                       style="padding:0.75rem;background:#334155;border:1px solid #374151;border-radius:0.5rem;color:#fff;outline:none;">
            </div>

            <input type="email" name="email" value="{{ old('email') }}" required placeholder="Email"
                   style="width:100%;padding:0.75rem;background:#334155;border:1px solid #374151;border-radius:0.5rem;color:#fff;outline:none;">

            <input type="text" name="phone" value="{{ old('phone') }}" placeholder="Phone"
                   style="width:100%;padding:0.75rem;background:#334155;border:1px solid #374151;border-radius:0.5rem;color:#fff;outline:none;">

            <input type="password" name="password" required placeholder="Password"
                   style="width:100%;padding:0.75rem;background:#334155;border:1px solid #374151;border-radius:0.5rem;color:#fff;outline:none;">

            <input type="password" name="password_confirmation" required placeholder="Confirm Password"
                   style="width:100%;padding:0.75rem;background:#334155;border:1px solid #374151;border-radius:0.5rem;color:#fff;outline:none;">

            <button type="submit" style="width:100%;padding:0.875rem;background:#f59e0b;color:#000;border:none;border-radius:0.5rem;font-weight:600;cursor:pointer;font-size:1rem;">
                Create Account
            </button>
        </form>

        <p style="text-align:center;margin-top:1rem;color:#64748b;font-size:0.875rem;">
            Already have an account? <a href="{{ route('login') }}" style="color:#f59e0b;">Sign in</a>
        </p>
    </div>
</div>
@endsection
