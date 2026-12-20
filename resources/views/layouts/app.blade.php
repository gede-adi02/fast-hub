<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'FASTHub') - Fakultas Sains dan Teknologi</title>

    @include('partials.theme-script')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-canvas text-ink">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-md focus:bg-accent focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-accent-ink">
        Lewati ke konten utama
    </a>

    <header class="sticky top-0 z-40 border-b border-line bg-surface/95 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-ink">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-md bg-accent text-xs font-bold text-accent-ink">
                        FH
                    </span>
                    <span class="text-base font-bold tracking-tight">FASTHub</span>
                </a>

                <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-6 text-sm font-medium">
                    <a href="{{ route('orkemas.index') }}"
                       class="py-1 transition-colors {{ request()->routeIs('orkemas.*') ? 'text-accent border-b-2 border-accent' : 'text-muted hover:text-ink' }}">
                        Orkemas
                    </a>
                    <a href="{{ route('announcements.index') }}"
                       class="py-1 transition-colors {{ request()->routeIs('announcements.*') ? 'text-accent border-b-2 border-accent' : 'text-muted hover:text-ink' }}">
                        Pengumuman
                    </a>
                    <a href="{{ route('events.index') }}"
                       class="py-1 transition-colors {{ request()->routeIs('events.*') ? 'text-accent border-b-2 border-accent' : 'text-muted hover:text-ink' }}">
                        Event
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-2.5">
                @include('partials.theme-toggle')

                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}"
                       class="hidden sm:inline-flex items-center rounded-md border border-line bg-surface px-3.5 py-2 text-sm font-medium text-ink transition-colors hover:bg-subtle">
                        Dashboard
                    </a>
                    <a href="{{ route('profile.edit') }}"
                    class="hidden sm:inline-flex items-center rounded-md px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('profile.*') ? 'bg-accent-soft text-accent' : 'text-muted hover:bg-subtle hover:text-ink' }}">
                        Profil
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="hidden sm:block">
                        @csrf
                        <button type="submit" class="inline-flex items-center rounded-md px-3 py-2 text-sm font-medium text-muted transition-colors hover:bg-subtle hover:text-ink">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="hidden sm:inline-flex items-center rounded-md px-3 py-2 text-sm font-medium text-ink transition-colors hover:bg-subtle">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="hidden sm:inline-flex items-center rounded-md bg-accent px-3.5 py-2 text-sm font-semibold text-accent-ink transition-colors hover:bg-accent-hover">
                        Daftar
                    </a>
                @endauth

                <button
                    type="button"
                    id="mobile-menu-toggle"
                    aria-expanded="false"
                    aria-controls="mobile-menu"
                    aria-label="Buka menu navigasi"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-md border border-line bg-surface text-ink md:hidden"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>
            </div>
        </div>

        <nav id="mobile-menu" aria-label="Navigasi seluler" class="hidden border-t border-line bg-surface px-4 py-4 md:hidden">
            <div class="flex flex-col gap-2 text-sm font-medium">
                <a href="{{ route('orkemas.index') }}" class="rounded-md px-3 py-2 {{ request()->routeIs('orkemas.*') ? 'bg-accent-soft text-accent' : 'text-ink hover:bg-subtle' }}">
                    Orkemas
                </a>
                <a href="{{ route('announcements.index') }}" class="rounded-md px-3 py-2 {{ request()->routeIs('announcements.*') ? 'bg-accent-soft text-accent' : 'text-ink hover:bg-subtle' }}">
                    Pengumuman
                </a>
                <a href="{{ route('events.index') }}" class="rounded-md px-3 py-2 {{ request()->routeIs('events.*') ? 'bg-accent-soft text-accent' : 'text-ink hover:bg-subtle' }}">
                    Event
                </a>
                <div class="my-1 border-t border-line"></div>
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}" class="rounded-md px-3 py-2 text-ink hover:bg-subtle">
                        Dashboard ({{ auth()->user()->full_name }})
                    </a>
                    <a href="{{ route('profile.edit') }}"
                    class="hidden sm:inline-flex items-center rounded-md px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('profile.*') ? 'bg-accent-soft text-accent' : 'text-muted hover:bg-subtle hover:text-ink' }}">
                        Profil
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full rounded-md px-3 py-2 text-left text-muted hover:bg-subtle hover:text-ink">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-md px-3 py-2 text-ink hover:bg-subtle">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="rounded-md bg-accent px-3 py-2 text-center font-semibold text-accent-ink">
                        Daftar akun mahasiswa
                    </a>
                @endauth
            </div>
        </nav>
    </header>

    <main id="main-content" class="flex-1">
        @if (session('success'))
            <div class="mx-auto max-w-6xl px-4 pt-6 sm:px-6 lg:px-8">
                <div role="status" class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900 dark:border-emerald-900/60 dark:bg-emerald-950/50 dark:text-emerald-200">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="mx-auto max-w-6xl px-4 pt-6 sm:px-6 lg:px-8">
                <div role="alert" class="rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-900 dark:border-rose-900/60 dark:bg-rose-950/50 dark:text-rose-200">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="mt-16 border-t border-line bg-surface">
        <div class="mx-auto flex max-w-6xl flex-col gap-4 px-4 py-8 text-sm text-muted sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <p>
                <span class="font-semibold text-ink">FASTHub</span> — Sistem informasi organisasi kemahasiswaan Fakultas Sains dan Teknologi.
            </p>
            <div class="flex items-center gap-5">
                <a href="{{ route('orkemas.index') }}" class="hover:text-ink">Orkemas</a>
                <a href="{{ route('announcements.index') }}" class="hover:text-ink">Pengumuman</a>
                <a href="{{ route('events.index') }}" class="hover:text-ink">Event</a>
            </div>
        </div>
    </footer>

    @include('partials.theme-handler')
    <script>
        (() => {
            const toggle = document.getElementById('mobile-menu-toggle');
            const menu = document.getElementById('mobile-menu');
            if (!toggle || !menu) return;

            toggle.addEventListener('click', () => {
                const isOpen = !menu.classList.contains('hidden');
                menu.classList.toggle('hidden', isOpen);
                toggle.setAttribute('aria-expanded', String(!isOpen));
            });
        })();
    </script>
</body>
</html>