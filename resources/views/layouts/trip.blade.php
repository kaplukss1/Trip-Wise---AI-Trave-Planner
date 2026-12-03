<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'TripWise — AI Travel Planner')</title>

  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    globalThis.tailwind = globalThis.tailwind || {};
    globalThis.tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            'brand-blue': '#192DEE',
            'brand-sky': '#38BDF8',
            'brand-blue-tint': '#E8ECFF',
            'brand-sky-tint': '#E0F2FE',
            'brand-orange': '#FF8A3D',
            'brand-orange-tint': '#FFF2E8',
            'success': '#15803D',
            'on-success': '#FFFFFF',
            'success-container': '#DCFCE7',
            'on-success-container': '#14532D',
            'warning': '#B45309',
            'on-warning': '#FFFFFF',
            'warning-container': '#FEF3C7',
            'on-warning-container': '#78350F',
            'info': '#0369A1',
            'on-info': '#FFFFFF',
            'info-container': '#E0F2FE',
            'on-info-container': '#0C4A6E',
            'light-primary': '#192DEE',
            'light-on-primary': '#FFFFFF',
            'light-primary-container': '#38BDF8',
            'light-on-primary-container': '#082F49',
            'light-secondary': '#9A4600',
            'light-on-secondary': '#FFFFFF',
            'light-secondary-container': '#FF8A3D',
            'light-on-secondary-container': '#3B1800',
            'light-background': '#F7FAFA',
            'light-on-background': '#181C1D',
            'light-surface': '#F7FAFA',
            'light-surface-container-lowest': '#FFFFFF',
            'light-surface-container-low': '#F1F4F4',
            'light-surface-container': '#EBEEEE',
            'light-surface-container-high': '#E6E9E9',
            'light-on-surface': '#181C1D',
            'light-surface-variant': '#E8ECFF',
            'light-on-surface-variant': '#3D4946',
            'light-outline': '#6D7A76',
            'light-outline-variant': '#BCC9C5',
          },
          borderRadius: {
            'sm': '4px',
            'DEFAULT': '8px',
            'md': '12px',
            'lg': '16px',
            'xl': '24px',
            'full': '9999px',
          },
          fontFamily: {
            'display': ['"Poppins"', 'sans-serif'],
            'headline': ['"Poppins"', 'sans-serif'],
            'title': ['"Inter"', 'sans-serif'],
            'body': ['"Inter"', 'sans-serif'],
            'label': ['"Inter"', 'sans-serif'],
          },
          fontSize: {
            'display-lg': ['40px', { lineHeight: '48px', letterSpacing: '-0.5px', fontWeight: '700' }],
            'headline-lg': ['28px', { lineHeight: '36px', letterSpacing: '-0.25px', fontWeight: '700' }],
            'headline-md': ['22px', { lineHeight: '30px', letterSpacing: '-0.15px', fontWeight: '600' }],
            'headline-sm': ['18px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '600' }],
            'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
            'body-lg': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
            'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
            'body-sm': ['12px', { lineHeight: '18px', letterSpacing: '0.1px', fontWeight: '400' }],
            'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '600' }],
            'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.2px', fontWeight: '600' }],
            'label-sm': ['11px', { lineHeight: '14px', letterSpacing: '0.3px', fontWeight: '600' }],
          },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <style>
    .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }
  </style>
</head>
<body class="bg-light-background text-light-on-background font-body antialiased">
  <div class="min-h-screen flex flex-col lg:flex-row">
    <!-- Desktop Left Sidebar -->
    <aside class="hidden lg:flex lg:flex-col lg:w-64 lg:shrink-0 bg-light-surface-container-lowest border-r border-light-outline-variant/40 min-h-screen p-5 justify-between sticky top-0 self-start">
      <div class="flex flex-col gap-8">
        <a href="{{ route('home') }}" class="flex items-center gap-3 px-2">
          <div class="w-10 h-10 rounded-md bg-gradient-to-br from-brand-blue to-brand-sky text-light-on-primary flex items-center justify-center shadow-sm">
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">explore</span>
          </div>
          <div>
            <span class="font-headline text-headline-sm text-light-on-surface block leading-none">TripWise</span>
            <span class="font-body text-body-sm text-light-on-surface-variant">AI Travel Planner</span>
          </div>
        </a>

        <nav aria-label="Navigasi utama" class="flex flex-col gap-1.5">
          <a href="{{ route('home') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md {{ request()->routeIs('home') ? 'bg-brand-blue-tint text-light-primary' : 'text-light-on-surface-variant hover:bg-light-surface-container-low transition-colors' }}">
            <span class="material-symbols-outlined text-[20px]">home</span>
            <span class="font-label text-label-lg">Beranda</span>
          </a>
          <a href="{{ url('/planner') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md {{ request()->is('planner*') ? 'bg-brand-blue-tint text-light-primary' : 'text-light-on-surface-variant hover:bg-light-surface-container-low transition-colors' }}">
            <span class="material-symbols-outlined text-[20px]">add_circle</span>
            <span class="font-label text-label-lg">Buat Rencana</span>
          </a>
          <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md {{ request()->routeIs('dashboard') ? 'bg-brand-blue-tint text-light-primary' : 'text-light-on-surface-variant hover:bg-light-surface-container-low transition-colors' }}">
            <span class="material-symbols-outlined text-[20px]">bar_chart</span>
            <span class="font-label text-label-lg">Dashboard</span>
          </a>
          <a href="{{ url('#') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md text-light-on-surface-variant hover:bg-light-surface-container-low transition-colors">
            <span class="material-symbols-outlined text-[20px]">person</span>
            <span class="font-label text-label-lg">Profil</span>
          </a>
        </nav>
      </div>

      @auth
      <div class="flex flex-col gap-2">
        <a href="{{ url('#') }}" class="flex items-center gap-3 p-3 rounded-md bg-light-surface-container-low hover:bg-light-surface-container transition-colors">
          <div class="w-10 h-10 rounded-full bg-brand-blue text-white flex items-center justify-center font-headline text-title-md shrink-0">
            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
          </div>
          <div class="min-w-0">
            <p class="font-label text-label-lg text-light-on-surface truncate">{{ Auth::user()->name }}</p>
            <p class="font-body text-body-sm text-light-on-surface-variant truncate">{{ Auth::user()->email }}</p>
          </div>
        </a>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-md text-red-600 hover:bg-red-50 font-label text-label-md transition-colors">
            <span class="material-symbols-outlined text-[18px]">logout</span>
            <span>Keluar</span>
          </button>
        </form>
      </div>
      @else
      <div class="flex flex-col gap-2">
        <a href="{{ route('login') }}" class="w-full text-center px-4 py-2.5 rounded-md bg-brand-blue-tint text-light-primary font-label text-label-lg">Login</a>
        <a href="{{ route('register') }}" class="w-full text-center px-4 py-2.5 rounded-md bg-light-primary text-white font-label text-label-lg">Register</a>
      </div>
      @endauth
    </aside>

    <!-- Main Content -->
    <div class="flex-1 min-w-0 pb-28 lg:pb-12">
      <!-- Mobile Top Bar -->
      <header class="lg:hidden flex items-center justify-between px-4 py-3.5 bg-light-surface-container-lowest border-b border-light-outline-variant/40 sticky top-0 z-30">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
          <div class="w-8 h-8 rounded-md bg-gradient-to-br from-brand-blue to-brand-sky text-light-on-primary flex items-center justify-center">
            <span class="material-symbols-outlined text-[18px]">explore</span>
          </div>
          <span class="font-headline text-headline-sm text-light-on-surface">TripWise</span>
        </a>
        @auth
        <a href="{{ url('#') }}" class="w-8 h-8 rounded-full bg-brand-blue text-white flex items-center justify-center font-label text-label-md">
          {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
        </a>
        @endauth
      </header>

      <main class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-8 flex flex-col gap-8">
        @yield('content')
      </main>
    </div>

    <!-- Floating Action Button -->
    <a href="{{ url('/planner') }}" class="fixed bottom-20 lg:bottom-8 right-5 lg:right-8 z-30 inline-flex items-center gap-2 px-5 py-3.5 rounded-full bg-light-secondary-