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
                            'brand': ['"Playfair Display"', 'Georgia', 'serif'],
                        },
                    },
                },
            };
        </script>
    @endif
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Inter:wght@400;500;600&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    <style>
        .font-brand { font-family: 'Playfair Display', Georgia, serif; }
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
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Top Masthead Row -->
            <div class="grid grid-cols-3 items-center h-20 gap-4">
                <!-- Left: Mobile Menu, Search Toggle & Nav Links -->
                <div class="flex items-center gap-3 sm:gap-5">
                    <button type="button" @click="mobileOpen = !mobileOpen" aria-label="Buka menu navigasi"
                        class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg text-dark-on-surface-variant hover:bg-dark-surface-container transition">
                        <span class="material-symbols-outlined text-xl" aria-hidden="true">menu</span>
                    </button>

                    <button type="button" @click="searchOpen = !searchOpen" aria-label="Cari artikel"
                        class="inline-flex items-center justify-center w-9 h-9 rounded-lg text-dark-on-surface-variant hover:bg-dark-surface-container transition"
                        :class="searchOpen ? 'text-crimson-accent bg-dark-surface-container' : ''">
                        <span class="material-symbols-outlined text-xl" aria-hidden="true">search</span>
                    </button>

                    <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-5 text-sm font-label font-medium">
                        <a href="{{ route('articles.index') }}" class="{{ request()->routeIs('articles.*') ? 'text-crimson-accent' : 'text-dark-on-surface-variant hover:text-dark-on-surface' }} transition">
                            {{ __('Beranda') }}
                        </a>
                        @if (isset($navItems))
                            @foreach ($navItems as $navItem)
                                <a href="{{ $navItem->url }}" @if ($navItem->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif
                                    class="text-dark-on-surface-variant hover:text-dark-on-surface transition">
                                    {{ $navItem->label }}
                                </a>
                            @endforeach
                        @endif
                    </nav>
                </div>

                <!-- Center: Centered Editorial Brand Emblem + Wordmark -->
                <div class="flex flex-col items-center justify-center">
                    <a href="{{ route('articles.index') }}" class="flex flex-col items-center gap-0.5 rounded-lg px-2 py-1">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo ArtikelRMA" class="w-9 h-9 rounded-lg object-cover border border-dark-outline-variant shadow-sm">
                        <span class="font-brand italic font-semibold text-xl text-dark-on-surface tracking-wide">ArtikelRMA</span>
                    </a>
                </div>

                <!-- Right: Theme Toggle, Language Switcher & Auth Actions -->
                <div class="flex items-center justify-end gap-2.5 sm:gap-3 text-sm">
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

            <!-- Expandable Search + Trending Artikel Panel -->
            <div x-show="searchOpen" x-transition x-cloak class="pb-5 pt-3 border-t border-dark-outline-variant">
                <div class="max-w-2xl mx-auto flex flex-col gap-3">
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
