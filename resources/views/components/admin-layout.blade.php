<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - {{ __('Admin Panel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased adminlte-body" x-data="{ sidebarOpen: false }">
        @php
            $isRtl = app()->getLocale() === 'ar';
            $sidebarHiddenClass = $isRtl ? 'translate-x-full md:translate-x-0' : '-translate-x-full md:translate-x-0';
            $sidebarSideClass = $isRtl ? 'left-auto right-0' : '';
            $mainSideClass = $isRtl ? 'md:ml-0 md:mr-[250px]' : '';
            $unreadCount = auth()->user()->unreadNotifications()->count();
        @endphp

        <div class="adminlte-wrapper">
            <aside class="adminlte-sidebar {{ $sidebarSideClass }}" :class="sidebarOpen ? 'translate-x-0' : '{{ $sidebarHiddenClass }}'">
                <div class="adminlte-sidebar-brand bg-[#2f353a]">
                    <a href="{{ route('admin.dashboard') }}" class="text-white tracking-wide">{{ __('Admin Panel') }}</a>
                </div>

                <nav class="adminlte-sidebar-nav">
                    <a href="{{ route('admin.dashboard') }}" class="adminlte-sidebar-link {{ request()->routeIs('admin.dashboard') ? 'adminlte-sidebar-link-active' : 'adminlte-sidebar-link-inactive' }}">{{ __('Dashboard') }}</a>
                    <a href="{{ route('notifications.index') }}" class="adminlte-sidebar-link {{ request()->routeIs('notifications.*') ? 'adminlte-sidebar-link-active' : 'adminlte-sidebar-link-inactive' }}">{{ __('Notifications') }} @if($unreadCount) ({{ $unreadCount }}) @endif</a>
                    <a href="{{ route('admin.users.index') }}" class="adminlte-sidebar-link {{ request()->routeIs('admin.users.*') ? 'adminlte-sidebar-link-active' : 'adminlte-sidebar-link-inactive' }}">{{ __('Users') }}</a>
                    <a href="{{ route('admin.categories.index') }}" class="adminlte-sidebar-link {{ request()->routeIs('admin.categories.*') ? 'adminlte-sidebar-link-active' : 'adminlte-sidebar-link-inactive' }}">{{ __('Categories') }}</a>
                    <a href="{{ route('admin.products.index') }}" class="adminlte-sidebar-link {{ request()->routeIs('admin.products.*') ? 'adminlte-sidebar-link-active' : 'adminlte-sidebar-link-inactive' }}">{{ __('Products') }}</a>
                    <a href="{{ route('admin.orders.index') }}" class="adminlte-sidebar-link {{ request()->routeIs('admin.orders.*') ? 'adminlte-sidebar-link-active' : 'adminlte-sidebar-link-inactive' }}">{{ __('Orders') }}</a>
                    <a href="{{ route('admin.stores.index') }}" class="adminlte-sidebar-link {{ request()->routeIs('admin.stores.*') ? 'adminlte-sidebar-link-active' : 'adminlte-sidebar-link-inactive' }}">{{ __('Stores') }}</a>
                    <a href="{{ route('admin.roles.index') }}" class="adminlte-sidebar-link {{ request()->routeIs('admin.roles.*') ? 'adminlte-sidebar-link-active' : 'adminlte-sidebar-link-inactive' }}">{{ __('Roles') }}</a>
                    <a href="{{ route('admin.permissions.index') }}" class="adminlte-sidebar-link {{ request()->routeIs('admin.permissions.*') ? 'adminlte-sidebar-link-active' : 'adminlte-sidebar-link-inactive' }}">{{ __('Permissions') }}</a>
                    <a href="{{ route('admin.categories.create') }}" class="adminlte-sidebar-link {{ request()->routeIs('admin.categories.create') ? 'adminlte-sidebar-link-active' : 'adminlte-sidebar-link-inactive' }}">{{ __('Add Category') }}</a>
                    <a href="{{ route('admin.products.create') }}" class="adminlte-sidebar-link {{ request()->routeIs('admin.products.create') ? 'adminlte-sidebar-link-active' : 'adminlte-sidebar-link-inactive' }}">{{ __('Add Product') }}</a>
                    <a href="{{ route('admin.stores.create') }}" class="adminlte-sidebar-link {{ request()->routeIs('admin.stores.create') ? 'adminlte-sidebar-link-active' : 'adminlte-sidebar-link-inactive' }}">{{ __('Add Store') }}</a>
                    <a href="{{ route('admin.roles.create') }}" class="adminlte-sidebar-link {{ request()->routeIs('admin.roles.create') ? 'adminlte-sidebar-link-active' : 'adminlte-sidebar-link-inactive' }}">{{ __('Add Role') }}</a>
                    <a href="{{ route('admin.permissions.create') }}" class="adminlte-sidebar-link {{ request()->routeIs('admin.permissions.create') ? 'adminlte-sidebar-link-active' : 'adminlte-sidebar-link-inactive' }}">{{ __('Add Permission') }}</a>
                    <a href="{{ route('store.index') }}" class="adminlte-sidebar-link adminlte-sidebar-link-inactive">{{ __('Store') }}</a>
                </nav>
            </aside>

            <div class="adminlte-main {{ $mainSideClass }}">
                <nav class="adminlte-topnav shadow-sm">
                    <div class="flex items-center gap-3">
                        <button type="button" @click="sidebarOpen = !sidebarOpen" class="md:hidden px-3 py-2 rounded-md border border-slate-300 text-slate-700">{{ __('Dashboard') }}</button>
                        <span class="text-sm font-medium text-slate-600">{{ __('Admin Panel') }}</span>
                    </div>

                    <div class="flex items-center gap-3 text-sm">
                        <a href="{{ route('notifications.index') }}" class="admin-btn-light !px-3 !py-1.5">
                            {{ __('Notifications') }} @if($unreadCount) ({{ $unreadCount }}) @endif
                        </a>
                        <div class="hidden sm:flex items-center gap-1 text-xs border border-slate-200 rounded-md p-1 bg-white">
                            <span class="px-2 text-slate-500">{{ __('Language') }}:</span>
                            <a href="{{ route('locale.switch', 'en') }}" class="px-2 py-1 rounded {{ app()->getLocale() === 'en' ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">{{ __('English') }}</a>
                            <a href="{{ route('locale.switch', 'ar') }}" class="px-2 py-1 rounded {{ app()->getLocale() === 'ar' ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">{{ __('Arabic') }}</a>
                        </div>
                        <span class="hidden sm:inline text-slate-600">{{ auth()->user()->name }}</span>
                        <a href="{{ route('profile.edit') }}" class="admin-btn-light !px-3 !py-1.5">{{ __('Profile') }}</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="admin-btn-danger !px-3 !py-1.5">{{ __('Log Out') }}</button>
                        </form>
                    </div>
                </nav>

                @isset($header)
                    <header class="adminlte-content-header">
                        {{ $header }}
                    </header>
                @endisset

                <main class="adminlte-content">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>