@extends('layouts.auth')

@section('title', 'Login - Grocery Store')

@section('content')
<div style="min-height:100vh;display:flex;align-items:center;justify-content:center;padding:2rem;">
    <div class="auth-card">
        
        <div class="auth-logo">
            <div class="auth-logo-icon"><i class="fas fa-shopping-basket"></i></div>
            <span style="font-size:1.25rem;font-weight:700;color:#fff;">Grocery<span style="color:#f59e0b;">Store</span></span>
        </div>

        <h1 style="font-size:1.5rem;font-weight:700;color:#fff;text-align:center;margin-bottom:0.5rem;">Welcome Back</h1>
        <p style="color:#94a3b8;text-align:center;margin-bottom:2rem;">Sign in to your account</p>

        <form action="{{ route('login.submit') }}" method="POST" style="display:flex;flex-direction:column;gap:1rem;">
            @csrf
            
            <div>
                <label style="color:#94a3b8;font-size:0.875rem;display:block;margin-bottom:0.25rem;">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       style="width:100%;padding:0.75rem;background:#334155;border:1px solid #374151;border-radius:0.5rem;color:#fff;outline:none;">
                @error('email') <span style="color:#ef4444;font-size:0.75rem;">{{ $message }}</span> @enderror
            </div>

            <div>
                <label style="color:#94a3b8;font-size:0.875rem;display:block;margin-bottom:0.25rem;">Password</label>
                <input type="password" name="password" required
                       style="width:100%;padding:0.75rem;background:#334155;border:1px solid #374151;border-radius:0.5rem;color:#fff;outline:none;">
            </div>

            <button type="submit" style="width:100%;padding:0.875rem;background:#f59e0b;color:#000;border:none;border-radius:0.5rem;font-weight:600;cursor:pointer;font-size:1rem;">
                Sign In
            </button>
        </form>

        <p style="text-align:center;margin-top:1rem;color:#64748b;font-size:0.875rem;">
            Don't have an account? <a href="{{ route('register') }}" style="color:#f59e0b;">Sign up</a>
        </p>
    </div>
</div>
@endsection
