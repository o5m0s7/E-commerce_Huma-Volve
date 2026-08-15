<nav class="navbar">
    <div class="navbar-container">
        
        <!-- Logo -->
        <a href="{{ route('home') }}" class="navbar-brand">
            <div class="navbar-logo">
                <i class="fas fa-shopping-basket"></i>
            </div>
            <span class="navbar-brand-text">Grocery<span class="navbar-brand-accent">Store</span></span>
        </a>

        <!-- Desktop Navigation -->
        <div class="navbar-links">
            <a href="{{ route('products.index') }}" class="nav-link">Products</a>
            <a href="#" class="nav-link">Categories</a>
            <a href="#" class="nav-link">Offers</a>
        </div>

        <!-- Search -->
        <div class="navbar-search">
            <form action="{{ route('products.index') }}" method="GET">
                <i class="fas fa-search search-icon"></i>
                <input type="text" name="search" placeholder="Search products..." class="search-input">
            </form>
        </div>

        <!-- Right Section -->
        <div class="navbar-actions">
            @auth
                <a href="{{ route('favorites.index') }}" class="navbar-icon">
                    <i class="fas fa-heart"></i>
                </a>
                
                <a href="{{ route('cart.index') }}" class="navbar-icon">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="navbar-badge">{{ Auth::user()->activeCart?->items->sum('quantity') ?? 0 }}</span>
                </a>

                <div class="user-menu">
                    <button onclick="toggleUserDropdown()" class="user-menu-btn">
                        <div class="user-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <span>{{ Auth::user()->firstname }}</span>
                    </button>
                    <div class="user-dropdown">
                        <a href="{{ route('profile') }}" class="dropdown-item">
                            <i class="fas fa-user"></i> Profile
                        </a>
                        <a href="{{ route('orders.index') }}" class="dropdown-item">
                            <i class="fas fa-box"></i> My Orders
                        </a>
                        <a href="{{ route('favorites.index') }}" class="dropdown-item">
                            <i class="fas fa-heart"></i> Favorites
                        </a>
                        <a href="{{ route('profile.addresses') }}" class="dropdown-item">
                            <i class="fas fa-map-marker-alt"></i> Addresses
                        </a>
                        <hr class="dropdown-divider">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item dropdown-item-danger">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="navbar-auth">
                    <a href="{{ route('login') }}" class="btn-login">Login</a>
                    <a href="{{ route('register') }}" class="btn-signup">Sign Up</a>
                </div>
            @endauth
        </div>

        <!-- Mobile Toggle -->
        <button class="mobile-toggle" onclick="toggleMobileMenu()">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <!-- Mobile Menu -->
    <div class="mobile-menu">
        <form action="{{ route('products.index') }}" method="GET" class="mobile-search">
            <input type="text" name="search" placeholder="Search products..." class="search-input" style="width:100%">
        </form>
        <a href="{{ route('products.index') }}" class="mobile-link">Products</a>
        <a href="#" class="mobile-link">Categories</a>
        <a href="#" class="mobile-link">Offers</a>
        @auth
            <a href="{{ route('orders.index') }}" class="mobile-link">My Orders</a>
            <a href="{{ route('profile') }}" class="mobile-link">Profile</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="dropdown-item dropdown-item-danger" style="width:100%; margin-top:0.5rem">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        @else
            <div class="navbar-auth-mobile">
                <a href="{{ route('login') }}" class="btn-login" style="text-align:center; padding:0.75rem; display:block">Login</a>
                <a href="{{ route('register') }}" class="btn-signup-mobile">Sign Up</a>
            </div>
        @endauth
    </div>
</nav>

<!-- Spacer -->
<div style="height: 4rem;"></div>
