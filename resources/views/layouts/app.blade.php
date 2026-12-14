<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ArtikelRMA — Edisi Editorial')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <script>
        (function () {
            if (localStorage.getItem('artikelrma-theme') === 'light') {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>

    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
        <script>
            tailwind.config = {
                darkMode: 'class',
                theme: {
                    extend: {
                        colors: {
                            'crimson-primary': '#B91C1C',
                            'crimson-hover': '#991B1B',
                            'crimson-tint': '#3B0D11',
                            'crimson-accent': '#F87171',
                            'crimson-accent-hover': '#FCA5A5',
                            'success': '#047857',
                            'on-success': '#FFFFFF',
                            'success-container': '#052E16',
                            'on-success-container': '#6EE7B7',
                            'danger': '#DC2626',
                            'on-danger': '#FFFFFF',
                            'danger-container': '#3B0D11',
                            'on-danger-container': '#FDA4AF',
                            'dark-primary': '#B91C1C',
                            'dark-on-primary': '#FFFFFF',
                            'dark-primary-container': '#3B0D11',
                            'dark-on-primary-container': '#FCA5A5',
                            'dark-secondary': '#27272F',
                            'dark-on-secondary': '#F4F4F5',
                            'dark-surface': '#0D0D10',
                            'dark-on-surface': '#F4F4F5',
                            'dark-surface-container-lowest': '#141418',
                            'dark-surface-container-low': '#1A1A20',
                            'dark-surface-container': '#222229',
                            'dark-surface-container-high': '#2C2C35',
                            'dark-on-surface-variant': '#D4D4D8',
                            'dark-muted': '#A1A1AA',
                            'dark-outline': '#52525B',
                            'dark-outline-variant': '#27272F',
                        },
                        fontFamily: {
                            'display': ['"Instrument Sans"', 'sans-serif'],
                            'headline': ['"Instrument Sans"', 'sans-serif'],
                            'title': ['"Instrument Sans"', 'sans-serif'],
                            'body': ['"Inter"', 'sans-serif'],
                            'label': ['"Instrument Sans"', 'sans-serif'],
                        },
                    },
                },
            };
        </script>
    @endif
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    <style>
        .material-symbols-outlined {
            display: inline-block;
            width: 1em;
            height: 1em;
            line-height: 1 !important;
            box-sizing: content-box;
            overflow: hidden;
            white-space: nowrap;
            vertical-align: middle;
        }
        [x-cloak] { display: none !important; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .nav-fade-right { background: linear-gradient(to left, #141418 15%, rgba(20, 20, 24, 0)); }
        .nav-fade-left { background: linear-gradient(to right, #141418 15%, rgba(20, 20, 24, 0)); }
        html:not(.dark) .nav-fade-right { background: linear-gradient(to left, #FFFFFF 15%, rgba(255, 255, 255, 0)); }
        html:not(.dark) .nav-fade-left { background: linear-gradient(to right, #FFFFFF 15%, rgba(255, 255, 255, 0)); }
        html:not(.dark) .bg-dark-surface { background-color: #FAFAFA !important; }
        html:not(.dark) .bg-dark-surface-container-lowest { background-color: #FFFFFF !important; }
        html:not(.dark) .bg-dark-surface-container-low { background-color: #F4F4F5 !important; }
        html:not(.dark) .bg-dark-surface-container { background-color: #E4E4E7 !important; }
        html:not(.dark) .bg-dark-secondary { background-color: #F4F4F5 !important; }
        html:not(.dark) .bg-dark-primary-container { background-color: #FEE2E2 !important; }
        html:not(.dark) .text-dark-on-surface { color: #18181B !important; }
        html:not(.dark) .text-dark-on-surface-variant { color: #3F3F46 !important; }
        html:not(.dark) .text-dark-muted { color: #71717A !important; }
        html:not(.dark) .text-dark-on-primary-container { color: #7F1D1D !important; }
        html:not(.dark) .text-crimson-accent { color: #B91C1C !important; }
        html:not(.dark) .text-crimson-accent-hover { color: #991B1B !important; }
        html:not(.dark) .border-dark-outline-variant { border-color: #E4E4E7 !important; }
        html:not(.dark) .divide-dark-outline-variant > :not([hidden]) ~ :not([hidden]) { border-color: #E4E4E7 !important; }
        html:not(.dark) .bg-success-container { background-color: #ECFDF5 !important; }
        html:not(.dark) .text-on-success-container { color: #065F46 !important; }
        html:not(.dark) .bg-danger-container { background-color: #FEE2E2 !important; }
        html:not(.dark) .text-on-danger-container { color: #7F1D1D !important; }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-dark-surface text-dark-on-surface font-body antialiased">
    <!-- Editorial Masthead Header -->
    <header class="sticky top-0 z-40 bg-dark-surface-container-lowest border-b border-dark-outline-variant"
        x-data="{ mobileOpen: false, searchOpen: {{ request()->filled('q') ? 'true' : 'false' }} }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <!-- Top Masthead Row -->
            <div class="flex items-center justify-between h-16 gap-3">
                <!-- Left: Mobile Menu, Brand Logo + Wordmark & Scrollable Nav Links -->
                <div class="flex items-center gap-3 lg:gap-5 flex-1 min-w-0">
                    <button type="button" @click="mobileOpen = !mobileOpen" aria-label="Buka menu navigasi"
                        class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg text-dark-on-surface-variant hover:bg-dark-surface-container transition shrink-0">
                        <span class="material-symbols-outlined text-xl" aria-hidden="true">menu</span>
                    </button>

                    <a href="{{ route('articles.index') }}" class="flex items-center gap-2.5 rounded-lg py-1 shrink-0">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo ArtikelRMA" class="w-8 h-8 rounded-lg object-cover border border-dark-outline-variant shadow-sm">
                        <span class="font-headline font-bold text-lg text-dark-on-surface tracking-tight">ArtikelRMA</span>
                    </a>

                    <div class="hidden lg:block relative flex-1 min-w-0"
                        x-data="{
                            activeCat: null,
                            dropLeft: 0,
                            dropTop: 64,
                            showLeftFade: false,
                            showRightFade: true,
                            updateFades(el) {
                                this.showLeftFade = el.scrollLeft > 8;
                                this.showRightFade = el.scrollLeft + el.clientWidth < el.scrollWidth - 8;
                            },
                            toggleCat(index, event) {
                                if (this.activeCat === index) {
                                    this.activeCat = null;
                                    return;
                                }
                                const rect = event.currentTarget.getBoundingClientRect();
                                this.dropLeft = Math.max(12, Math.min(rect.left, window.innerWidth - 304));
                                this.dropTop = rect.bottom + 10;
                                this.activeCat = index;
                            }
                        }"
                        @click.outside="activeCat = null"
                        @keydown.escape.window="activeCat = null">

                        <div x-show="showLeftFade" x-cloak class="pointer-events-none absolute inset-y-0 left-0 w-10 nav-fade-left z-10"></div>
                        <div x-show="showRightFade" class="pointer-events-none absolute inset-y-0 right-0 w-12 nav-fade-right z-10"></div>

                        <nav aria-label="Navigasi utama"
                            x-ref="navScroll"
                            x-init="$nextTick(() => updateFades($refs.navScroll))"
                            @scroll="updateFades($refs.navScroll); activeCat = null"
                            @resize.window="updateFades($refs.navScroll); activeCat = null"
                            class="flex items-center gap-4 xl:gap-5 text-xs xl:text-sm font-label font-medium overflow-x-auto no-scrollbar pr-10 py-1.5">
                            <a href="{{ route('articles.index') }}" class="whitespace-nowrap shrink-0 {{ request()->routeIs('articles.index') && !request()->filled('category') ? 'text-crimson-accent' : 'text-dark-on-surface-variant hover:text-dark-on-surface' }} transition">
                                {{ __('Beranda') }}
                            </a>

                            @if (isset($navCategories))
                                @foreach ($navCategories as $cat)
                                    <button type="button" @click.stop="toggleCat({{ $loop->index }}, $event)"
                                        class="inline-flex items-center gap-0.5 whitespace-nowrap shrink-0 transition"
                                        :class="activeCat === {{ $loop->index }} || {{ request('category') === $cat['name'] ? 'true' : 'false' }} ? 'text-crimson-accent' : 'text-dark-on-surface-variant hover:text-dark-on-surface'">
                                        <span>{{ $cat['name'] }}</span>
                                        <span class="material-symbols-outlined text-sm transition-transform" :class="activeCat === {{ $loop->index }} ? 'rotate-180' : ''" aria-hidden="true">expand_more</span>
                                    </button>
                                @endforeach
                            @endif

                            @if (isset($navItems))
                                @foreach ($navItems as $navItem)
                                    <a href="{{ $navItem->url }}" @if ($navItem->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif
                                        class="whitespace-nowrap shrink-0 text-dark-on-surface-variant hover:text-dark-on-surface transition">
                                        {{ $navItem->label }}
                                    </a>
                                @endforeach
                            @endif
                        </nav>

                        @if (isset($navCategories))
                            @foreach ($navCategories as $cat)
                                <div x-show="activeCat === {{ $loop->index }}" x-cloak
                                    :style="{ left: dropLeft + 'px', top: dropTop + 'px' }"
                                    class="fixed w-72 bg-dark-surface-container-lowest rounded-xl border border-dark-outline-variant shadow-xl overflow-hidden z-50">
                                    <div class="px-4 py-2.5 border-b border-dark-outline-variant bg-dark-surface-container-low">
                                        <a href="{{ route('articles.index', ['category' => $cat['name']]) }}" class="text-xs font-bold text-crimson-accent hover:underline block">
                                            {{ $cat['name'] }} &rarr;
                                        </a>
                                        <p class="text-[11px] text-dark-muted mt-0.5">{{ $cat['description'] }}</p>
                                    </div>

                                    @if ($cat['articles']->isNotEmpty())
                                        <ul class="divide-y divide-dark-outline-variant max-h-72 overflow-y-auto">
                                            @foreach ($cat['articles'] as $catArticle)
                                                <li>
                                                    <a href="{{ route('articles.show', $catArticle) }}"
                                                        class="flex items-center gap-3 px-4 py-2.5 hover:bg-dark-surface-container-low transition {{ request()->route('article')?->is($catArticle) ? 'bg-dark-surface-container-low text-crimson-accent' : 'text-dark-on-surface' }}">
                                                        @if ($catArticle->imageUrl())
                                                            <img src="{{ $catArticle->imageUrl() }}" alt="{{ $catArticle->title }}" class="w-9 h-7 rounded object-cover border border-dark-outline-variant shrink-0">
                                                        @endif
                                                        <div class="min-w-0 flex-1">
                                                            <div class="text-xs font-semibold truncate">{{ $catArticle->title }}</div>
                                                            <div class="text-[11px] text-dark-muted">{{ $catArticle->comments_count }} {{ __('komentar') }}</div>
                                                        </div>
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <div class="px-4 py-3 text-xs text-dark-muted">
                                            Belum ada artikel di kategori ini.
                                        </div>
                                    @endif

                                    <a href="{{ route('articles.index', ['category' => $cat['name']]) }}" class="block px-4 py-2 text-center text-[11px] font-semibold text-crimson-accent hover:bg-dark-surface-container-low border-t border-dark-outline-variant transition">
                                        {{ __('Lihat Semua Artikel') }}
                                    </a>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>

                <!-- Right: Search Toggle, Theme Toggle, Language Switcher & Auth Actions -->
                <div class="flex items-center justify-end gap-2 sm:gap-3 text-sm shrink-0">
                    <button type="button" @click.stop="searchOpen = !searchOpen" aria-label="Cari artikel"
                        class="inline-flex items-center justify-center w-9 h-9 rounded-lg text-dark-on-surface-variant hover:bg-dark-surface-container transition"
                        :class="searchOpen ? 'text-crimson-accent bg-dark-surface-container' : ''">
                        <span class="material-symbols-outlined text-xl" aria-hidden="true">search</span>
                    </button>

                    <button type="button" data-theme-toggle aria-label="Ubah tema terang atau gelap" title="Ubah tema (Gelap / Terang)"
                        class="inline-flex items-center justify-center w-9 h-9 rounded-lg text-dark-on-surface-variant hover:bg-dark-surface-container transition">
                        <span class="material-symbols-outlined text-xl" data-theme-icon aria-hidden="true">light_mode</span>
                    </button>

                    <form method="POST" action="{{ route('locale.update') }}" class="hidden sm:inline-flex items-center rounded-full bg-dark-surface-container p-1 border border-dark-outline-variant text-xs">
                        @csrf
                        <button type="submit" name="locale" value="id"
                            class="px-2.5 py-0.5 rounded-full font-label font-semibold transition {{ app()->getLocale() === 'id' ? 'bg-dark-surface-container-lowest text-crimson-accent shadow-sm' : 'text-dark-on-surface-variant hover:text-dark-on-surface' }}">
                            ID
                        </button>
                        <button type="submit" name="locale" value="en"
                            class="px-2.5 py-0.5 rounded-full font-label font-semibold transition {{ app()->getLocale() === 'en' ? 'bg-dark-surface-container-lowest text-crimson-accent shadow-sm' : 'text-dark-on-surface-variant hover:text-dark-on-surface' }}">
                            EN
                        </button>
                    </form>

                    @auth
                        <a href="{{ route('profile.edit') }}" class="hidden md:inline-flex items-center gap-2 px-2.5 py-1.5 rounded-full hover:bg-dark-surface-container text-dark-on-surface transition">
                            @if (auth()->user()->avatarUrl())
                                <img src="{{ auth()->user()->avatarUrl() }}" alt="{{ auth()->user()->name }}" class="w-7 h-7 rounded-full object-cover border border-dark-outline-variant">
                            @else
                                <span class="w-7 h-7 rounded-full bg-crimson-primary text-white flex items-center justify-center font-label text-xs font-bold">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </span>
                            @endif
                            <span class="font-label font-medium text-sm">{{ auth()->user()->name }}</span>
                        </a>

                        <form method="POST" action="{{ route('logout') }}" class="hidden md:block">
                            @csrf
                            <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-dark-surface-container-lowest text-dark-on-surface border border-dark-outline-variant hover:bg-dark-surface-container font-label font-medium transition">
                                {{ __('Keluar') }}
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="hidden md:inline-flex font-label font-semibold text-dark-on-surface hover:text-crimson-accent px-2 py-1.5 transition">
                            {{ __('Masuk') }}
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-crimson-primary text-white hover:bg-crimson-hover font-label font-semibold transition shadow-sm">
                            {{ __('Daftar') }}
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Admin Navigation Bar (Visible for Admins on Desktop) -->
            @auth
                @if (auth()->user()->isAdmin())
                    <nav aria-label="Navigasi Admin" class="hidden lg:flex items-center justify-center gap-6 py-2.5 border-t border-dark-outline-variant text-xs font-label font-semibold uppercase tracking-wider">
                        <a href="{{ route('admin.articles.index') }}" class="{{ request()->routeIs('admin.articles.*') ? 'text-crimson-accent' : 'text-dark-on-surface-variant hover:text-dark-on-surface' }} transition">
                            {{ __('Kelola Artikel') }}
                        </a>
                        <a href="{{ route('admin.comments.index') }}" class="{{ request()->routeIs('admin.comments.*') ? 'text-crimson-accent' : 'text-dark-on-surface-variant hover:text-dark-on-surface' }} transition">
                            {{ __('Moderasi Komentar') }}
                        </a>
                        <a href="{{ route('admin.navigations.index') }}" class="{{ request()->routeIs('admin.navigations.*') ? 'text-crimson-accent' : 'text-dark-on-surface-variant hover:text-dark-on-surface' }} transition">
                            {{ __('Kelola Navigasi') }}
                        </a>
                        <a href="{{ route('admin.contacts.index') }}" class="{{ request()->routeIs('admin.contacts.*') ? 'text-crimson-accent' : 'text-dark-on-surface-variant hover:text-dark-on-surface' }} transition">
                            {{ __('Kelola Kontak') }}
                        </a>
                        <a href="{{ route('admin.support.index') }}" class="inline-flex items-center gap-1.5 {{ request()->routeIs('admin.support.*') ? 'text-crimson-accent' : 'text-dark-on-surface-variant hover:text-dark-on-surface' }} transition">
                            <span>{{ __('CS Chat') }}</span>
                            @if (($unreadSupportCount ?? 0) > 0)
                                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-crimson-primary text-white">{{ $unreadSupportCount }}</span>
                            @endif
                        </a>
                    </nav>
                @endif
            @endauth

            <!-- Floating Search + Trending Artikel Panel -->
            <div x-show="searchOpen" x-transition x-cloak
                @click.outside="searchOpen = false"
                @keydown.escape.window="searchOpen = false"
                class="absolute inset-x-4 sm:inset-x-6 lg:inset-x-8 top-full mt-2 z-50 pointer-events-none">
                <div class="max-w-2xl mx-auto flex flex-col gap-3 bg-dark-surface-container-lowest rounded-xl border border-dark-outline-variant shadow-2xl p-4 pointer-events-auto">
                    <form method="GET" action="{{ route('articles.index') }}" role="search" class="relative flex items-center w-full">
                        <span class="material-symbols-outlined text-lg text-dark-muted absolute left-3.5 pointer-events-none" aria-hidden="true">search</span>
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Cari artikel atau topik...') }}"
                            class="w-full pl-10 pr-24 py-2.5 rounded-lg bg-dark-surface-container-low border border-crimson-primary text-dark-on-surface placeholder:text-dark-muted text-sm focus:outline-none focus:ring-2 focus:ring-crimson-accent">
                        <button type="submit" class="absolute right-1.5 px-3.5 py-1.5 rounded-lg bg-crimson-primary text-white hover:bg-crimson-hover font-label text-xs font-semibold transition">
                            {{ __('Cari') }}
                        </button>
                    </form>

                    @if (isset($trendingArticles) && $trendingArticles->isNotEmpty())
                        <div class="bg-dark-surface-container-lowest rounded-xl border border-dark-outline-variant shadow-sm overflow-hidden">
                            <div class="px-4 py-2 border-b border-dark-outline-variant bg-dark-surface-container-low flex items-center gap-2">
                                <span class="material-symbols-outlined text-base text-crimson-accent" aria-hidden="true">trending_up</span>
                                <span class="font-label text-xs font-semibold text-dark-on-surface uppercase tracking-wider">{{ __('Trending Artikel') }}</span>
                            </div>
                            <ul class="divide-y divide-dark-outline-variant">
                                @foreach ($trendingArticles as $trending)
                                    <li>
                                        <a href="{{ route('articles.show', $trending) }}"
                                            class="px-4 py-2.5 flex items-center justify-between gap-3 hover:bg-dark-surface-container-low transition">
                                            <span class="text-sm text-dark-on-surface font-medium truncate">{{ $trending->title }}</span>
                                            <span class="text-xs text-dark-muted tabular-nums shrink-0">{{ $trending->comments_count }} {{ __('komentar') }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Mobile Menu Drawer -->
            <div x-show="mobileOpen" x-transition x-cloak class="lg:hidden pb-4 pt-3 border-t border-dark-outline-variant flex flex-col gap-3 text-sm">
                <nav class="flex flex-col gap-1">
                    <a href="{{ route('articles.index') }}" class="px-3 py-2 rounded-lg text-dark-on-surface hover:bg-dark-surface-container font-label font-medium">{{ __('Beranda') }}</a>
                    @if (isset($navCategories))
                        @foreach ($navCategories as $cat)
                            <div x-data="{ openMobCat: false }">
                                <button type="button" @click="openMobCat = !openMobCat"
                                    class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-dark-on-surface-variant hover:bg-dark-surface-container font-label font-medium">
                                    <span>{{ $cat['name'] }}</span>
                                    <span class="material-symbols-outlined text-base transition-transform" :class="openMobCat ? 'rotate-180' : ''" aria-hidden="true">expand_more</span>
                                </button>
                                <div x-show="openMobCat" x-cloak class="pl-4 flex flex-col gap-1 mt-1">
                                    <a href="{{ route('articles.index', ['category' => $cat['name']]) }}" class="px-3 py-1 rounded-lg text-xs font-semibold text-crimson-accent">
                                        Semua {{ $cat['name'] }} &rarr;
                                    </a>
                                    @foreach ($cat['articles'] as $catArticle)
                                        <a href="{{ route('articles.show', $catArticle) }}" class="px-3 py-1 rounded-lg text-xs text-dark-on-surface-variant hover:bg-dark-surface-container truncate">
                                            {{ $catArticle->title }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    @endif
                    @if (isset($navItems))
                        @foreach ($navItems as $navItem)
                            <a href="{{ $navItem->url }}" @if ($navItem->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif
                                class="px-3 py-2 rounded-lg text-dark-on-surface-variant hover:bg-dark-surface-container font-label font-medium">{{ $navItem->label }}</a>
                        @endforeach
                    @endif

                    @auth
                        @if (auth()->user()->isAdmin())
                            <div class="my-1 border-t border-dark-outline-variant"></div>
                            <a href="{{ route('admin.articles.index') }}" class="px-3 py-2 rounded-lg text-dark-on-surface-variant hover:bg-dark-surface-container font-label font-medium">{{ __('Kelola Artikel') }}</a>
                            <a href="{{ route('admin.comments.index') }}" class="px-3 py-2 rounded-lg text-dark-on-surface-variant hover:bg-dark-surface-container font-label font-medium">{{ __('Moderasi Komentar') }}</a>
                            <a href="{{ route('admin.navigations.index') }}" class="px-3 py-2 rounded-lg text-dark-on-surface-variant hover:bg-dark-surface-container font-label font-medium">{{ __('Kelola Navigasi') }}</a>
                            <a href="{{ route('admin.contacts.index') }}" class="px-3 py-2 rounded-lg text-dark-on-surface-variant hover:bg-dark-surface-container font-label font-medium">{{ __('Kelola Kontak') }}</a>
                            <a href="{{ route('admin.support.index') }}" class="px-3 py-2 rounded-lg text-dark-on-surface-variant hover:bg-dark-surface-container font-label font-medium">{{ __('CS Chat') }} ({{ $unreadSupportCount ?? 0 }})</a>
                        @else
                            <a href="{{ route('support.index') }}" class="px-3 py-2 rounded-lg text-dark-on-surface-variant hover:bg-dark-surface-container font-label font-medium">{{ __('Customer Service') }}</a>
                        @endif
                    @endauth
                </nav>

                <div class="flex items-center justify-between gap-3 pt-3 border-t border-dark-outline-variant">
                    <form method="POST" action="{{ route('locale.update') }}" class="inline-flex items-center rounded-full bg-dark-surface-container p-1 border border-dark-outline-variant text-xs">
                        @csrf
                        <button type="submit" name="locale" value="id" class="px-2.5 py-0.5 rounded-full {{ app()->getLocale() === 'id' ? 'bg-dark-surface-container-lowest text-crimson-accent shadow-sm font-semibold' : 'text-dark-on-surface-variant' }}">ID</button>
                        <button type="submit" name="locale" value="en" class="px-2.5 py-0.5 rounded-full {{ app()->getLocale() === 'en' ? 'bg-dark-surface-container-lowest text-crimson-accent shadow-sm font-semibold' : 'text-dark-on-surface-variant' }}">EN</button>
                    </form>

                    @auth
                        <div class="flex items-center gap-3">
                            <a href="{{ route('profile.edit') }}" class="text-dark-on-surface font-medium">{{ __('Profil') }}</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-crimson-accent font-semibold">{{ __('Keluar') }}</button>
                            </form>
                        </div>
                    @else
                        <div class="flex items-center gap-2">
                            <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-lg border border-dark-outline-variant text-dark-on-surface font-medium">{{ __('Masuk') }}</a>
                            <a href="{{ route('register') }}" class="px-3 py-1.5 rounded-lg bg-crimson-primary text-white font-medium">{{ __('Daftar') }}</a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>

        @if (isset($trendingArticles) && $trendingArticles->isNotEmpty())
            <div class="bg-crimson-primary text-white">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex items-center justify-center gap-2.5 text-center text-xs sm:text-sm">
                    <span class="material-symbols-outlined text-base shrink-0" aria-hidden="true">auto_stories</span>
                    <p class="truncate">
                        <span class="opacity-90">Edisi Pilihan:</span>
                        <a href="{{ route('articles.show', $trendingArticles->first()) }}" class="hover:opacity-90 font-label font-semibold ml-1">
                            {{ $trendingArticles->first()->title }}
                        </a>
                    </p>
                </div>
            </div>
        @endif
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-10">
        @if (session('status'))
            <div x-data="{ show: true }" x-show="show" x-transition
                class="mb-6 flex items-center justify-between gap-4 rounded-xl border border-dark-outline-variant bg-success-container px-4 py-3 text-sm text-on-success-container">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">check_circle</span>
                    <span>{{ session('status') }}</span>
                </div>
                <button type="button" @click="show = false" class="hover:opacity-75 font-semibold">&times;</button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Floating Customer Service Button -->
    @if (!request()->routeIs('support.*', 'admin.support.*'))
        <a href="{{ auth()->check() ? (auth()->user()->isAdmin() ? route('admin.support.index') : route('support.index')) : route('login') }}"
            class="fixed bottom-5 right-5 z-30 inline-flex items-center gap-2 px-4 py-3 rounded-full bg-crimson-primary hover:bg-crimson-hover text-white text-sm font-label font-semibold shadow-lg transition">
            <span class="material-symbols-outlined text-lg" aria-hidden="true">support_agent</span>
            <span>{{ auth()->check() && auth()->user()->isAdmin() ? __('CS Chat') : __('Customer Service') }}</span>
            @if (auth()->check() && auth()->user()->isAdmin() && ($unreadSupportCount ?? 0) > 0)
                <span class="px-1.5 py-0.5 rounded-full text-[11px] bg-white text-crimson-primary font-bold">{{ $unreadSupportCount }}</span>
            @endif
        </a>
    @endif

    <footer class="border-t border-dark-outline-variant bg-dark-surface-container-lowest mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            @if (isset($footerContacts) && $footerContacts->isNotEmpty())
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 mb-6 border-b border-dark-outline-variant">
                    <div>
                        <h3 class="font-headline text-sm font-bold text-dark-on-surface">{{ __('Hubungi Kami') }}</h3>
                        <p class="text-xs text-dark-muted mt-0.5">{{ __('Terhubung dengan tim ArtikelRMA melalui saluran berikut.') }}</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        @foreach ($footerContacts as $contact)
                            @php($contactUrl = $contact->resolvedUrl())
                            @if ($contactUrl)
                                <a href="{{ $contactUrl }}" @if (!str_starts_with($contactUrl, 'mailto:')) target="_blank" rel="noopener noreferrer" @endif
                                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-dark-outline-variant bg-dark-surface-container-low hover:border-crimson-primary text-xs text-dark-on-surface-variant hover:text-crimson-accent transition">
                                    <span class="font-semibold">{{ $contact->label }}:</span>
                                    <span>{{ $contact->value }}</span>
                                </a>
                            @else
                                <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-dark-outline-variant bg-dark-surface-container-low text-xs text-dark-on-surface-variant">
                                    <span class="font-semibold">{{ $contact->label }}:</span>
                                    <span>{{ $contact->value }}</span>
                                </span>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="text-center text-xs text-dark-muted">
                &copy; {{ date('Y') }} ArtikelRMA &mdash; Editorial Noir &amp; Crimson.
            </div>
        </div>
    </footer>

    <script>
        (function () {
            var root = document.documentElement;
            function syncIcons() {
                var isDark = root.classList.contains('dark');
                document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
                    btn.setAttribute('aria-pressed', String(isDark));
                    var icon = btn.querySelector('[data-theme-icon]');
                    if (icon) icon.textContent = isDark ? 'light_mode' : 'dark_mode';
                });
            }
            syncIcons();
            document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    root.classList.toggle('dark');
                    localStorage.setItem('artikelrma-theme', root.classList.contains('dark') ? 'dark' : 'light');
                    syncIcons();
                });
            });
        })();

        function resetMarkedForms() {
            document.querySelectorAll('form[data-reset-on-back="true"]').forEach(function (form) {
                form.reset();
                form.querySelectorAll('input:not([type="hidden"]):not([type="checkbox"]):not([type="radio"])').forEach(function (input) {
                    input.value = '';
                });
                form.querySelectorAll('input[type="checkbox"], input[type="radio"]').forEach(function (input) {
                    input.checked = false;
                });
            });
        }

        window.addEventListener('pageshow', function (event) {
            const navEntries = window.performance && performance.getEntriesByType
                ? performance.getEntriesByType('navigation')
                : [];
            const isBackForward = navEntries.length > 0 && navEntries[0].type === 'back_forward';

            if (event.persisted || isBackForward) {
                resetMarkedForms();
                window.location.replace(window.location.href);
                return;
            }

            if (!document.querySelector('[data-has-validation-errors="true"]')) {
                setTimeout(resetMarkedForms, 50);
            }
        });
    </script>
</body>
</html>
