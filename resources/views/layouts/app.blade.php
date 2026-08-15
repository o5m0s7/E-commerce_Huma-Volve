<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Grocery Store')</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/front/main.css') }}">
    <link rel="stylesheet" href="{{ asset('css/front/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/front/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/front/product-card.css') }}">

    @stack('styles')
</head>
<body>
    
    @include('partials.navbar')
    
    <main class="main-content">
        @yield('content')
    </main>
    
    @include('partials.footer')
    @auth
    <script>
        window.favoriteMealIds = @json(Auth::user()->favorites()->pluck('meal_id')->toArray());
    </script>
    @else
    <script>
        window.favoriteMealIds = [];
    </script>
    @endauth

    <script>
        function toggleMobileMenu() { document.querySelector('.mobile-menu').classList.toggle('active'); }
        function toggleUserDropdown() { document.querySelector('.user-dropdown').classList.toggle('active'); }
        document.addEventListener('click', function(e) { if (!e.target.closest('.user-menu')) { document.querySelector('.user-dropdown')?.classList.remove('active'); } });

        function showToast(msg) {
            let t = document.getElementById('toast');
            if (!t) {
                t = document.createElement('div');
                t.id = 'toast';
                t.style.cssText = 'display:none;position:fixed;bottom:20px;left:50%;transform:translateX(-50%);background:#1e293b;color:#fff;padding:12px 24px;border-radius:8px;z-index:9999;border:1px solid #374151;font-size:14px;';
                document.body.appendChild(t);
            }
            t.textContent = msg;
            t.style.display = 'block';
            setTimeout(() => t.style.display = 'none', 2500);
        }

        async function addToCart(mealId, quantity = 1) {
            try {
                const res = await fetch('/cart/add', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    credentials: 'include',   // 👈 يرسل الكوكيز (مهم!)
                    body: JSON.stringify({ meal_id: mealId, quantity: parseInt(quantity) })
                });
                const data = await res.json();
                if (data.success) {
                    showToast('✅ Added to cart!');
                    setTimeout(() => location.reload(), 500);
                } else {
                    showToast('❌ ' + (data.message || 'Failed'));
                }
            } catch (e) {
                showToast('⚠️ An error occurred. Please try again.');
            }
        }

        async function toggleFavorite(mealId) {
            try {
                const res = await fetch(`/favorites/${mealId}/toggle`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    credentials: 'same-origin'   // مهم لإرسال الكوكيز
                });
                const data = await res.json();
                if (data.success) {
                    if (data.data.is_favorited) {
                        if (!window.favoriteMealIds.includes(mealId)) window.favoriteMealIds.push(mealId);
                    } else {
                        window.favoriteMealIds = window.favoriteMealIds.filter(id => id != mealId);
                    }
                    applyFavorites();
                    showToast(data.data.is_favorited ? '❤️ Added!' : '💔 Removed');
                }
            } catch (e) {
                showToast('⚠️ Please login first');
            }
        }

        function applyFavorites() {
            document.querySelectorAll('[data-fav-meal]').forEach(btn => {
                const mealId = btn.dataset.favMeal;
                const isFav = window.favoriteMealIds.includes(parseInt(mealId));
                const icon = btn.querySelector('i');
                if (isFav) {
                    icon.className = 'fas fa-heart';
                    btn.style.color = '#ef4444';
                    btn.style.borderColor = '#ef4444';
                } else {
                    icon.className = 'far fa-heart';
                    btn.style.color = '#94a3b8';
                    btn.style.borderColor = '#374151';
                }
            });
        }
        document.addEventListener('DOMContentLoaded', applyFavorites);
    </script>

    @stack('scripts')
</body>
</html>
