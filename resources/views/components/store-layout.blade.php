<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? (config('app.name').' - '.__('Store')) }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="store-body">
    @php($cartCount = collect(session('cart', []))->sum(fn ($row) => (int) ($row['quantity'] ?? 0)))
    <div class="store-shell">
        <aside class="store-sidebar">
            <a href="{{ route('store.index') }}" class="store-brand">{{ config('app.name', 'Store') }}</a>

            <nav class="store-sidebar-nav">
                <a href="{{ route('store.index') }}" class="store-sidebar-link {{ request()->routeIs('store.index') ? 'store-sidebar-link-active' : '' }}">
                    {{ __('Store Home') }}
                </a>
                <a href="{{ route('store.stores.index') }}" class="store-sidebar-link {{ request()->routeIs('store.stores.*') ? 'store-sidebar-link-active' : '' }}">
                    {{ __('Vendors') }}
                </a>
                <a href="{{ route('store.cart.index') }}" class="store-sidebar-link {{ request()->routeIs('store.cart.*') ? 'store-sidebar-link-active' : '' }}">
                    {{ __('Cart') }} @if($cartCount) ({{ $cartCount }}) @endif
                </a>

                @auth
                    <a href="{{ route('store.orders.index') }}" class="store-sidebar-link {{ request()->routeIs('store.orders.*') ? 'store-sidebar-link-active' : '' }}">{{ __('My Orders') }}</a>
                    <a href="{{ route('payment-profile.edit') }}" class="store-sidebar-link {{ request()->routeIs('payment-profile.*') ? 'store-sidebar-link-active' : '' }}">{{ __('Payment Information') }}</a>
                    <a href="{{ route('dashboard') }}" class="store-sidebar-link {{ request()->routeIs('dashboard') ? 'store-sidebar-link-active' : '' }}">{{ __('Dashboard') }}</a>

                    @if (auth()->user()->hasRole('admin'))
                        <a href="{{ route('admin.dashboard') }}" class="store-sidebar-link">{{ __('Admin Panel') }}</a>
                    @endif

                    @if (auth()->user()->hasAnyRole(['seller', 'admin']))
                        <a href="{{ route('seller.dashboard') }}" class="store-sidebar-link">{{ __('Seller Panel') }}</a>
                    @endif
                @endauth
            </nav>

            <div class="store-sidebar-title">{{ __('Categories') }}</div>
            <div class="store-categories">
                <a href="{{ route('store.index') }}" class="store-category-link {{ empty($selectedCategory) ? 'store-category-link-active' : '' }}">{{ __('All categories') }}</a>
                @foreach (($categories ?? collect()) as $category)
                    <a
                        href="{{ route('store.index', ['category' => $category->id]) }}"
                        class="store-category-link {{ (int) ($selectedCategory ?? 0) === $category->id ? 'store-category-link-active' : '' }}"
                    >
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </aside>

        <div class="store-main">
            <header class="store-topbar">
                <div>
                    <h1 class="store-topbar-title">{{ $headerTitle ?? __('Store') }}</h1>
                    @isset($headerSubtitle)
                        <p class="store-topbar-subtitle">{{ $headerSubtitle }}</p>
                    @endisset
                </div>

                <div class="store-topbar-actions">
                    <div class="store-lang-switch">
                        <span>{{ __('Language') }}:</span>
                        <a href="{{ route('locale.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">{{ __('English') }}</a>
                        <a href="{{ route('locale.switch', 'ar') }}" class="{{ app()->getLocale() === 'ar' ? 'active' : '' }}">{{ __('Arabic') }}</a>
                    </div>

                    <a href="{{ route('store.cart.index') }}" class="store-btn-light">{{ __('Cart') }} @if($cartCount) ({{ $cartCount }}) @endif</a>

                    @guest
                        <a href="{{ route('login') }}" class="store-btn-primary">{{ __('Login') }}</a>
                    @else
                        <a href="{{ route('store.orders.index') }}" class="store-btn-light">{{ __('My Orders') }}</a>
                        <a href="{{ route('payment-profile.edit') }}" class="store-btn-light">{{ __('Payment Info') }}</a>
                        <a href="{{ route('profile.edit') }}" class="store-btn-light">{{ __('Profile') }}</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="store-btn-light">{{ __('Log Out') }}</button>
                        </form>
                    @endguest
                </div>
            </header>

            <main class="store-content">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
