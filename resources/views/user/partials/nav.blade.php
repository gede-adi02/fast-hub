<nav aria-label="Navigasi area mahasiswa" class="mt-6 flex items-center gap-6 overflow-x-auto border-b border-line text-sm font-medium">
    <a href="{{ route('user.dashboard') }}"
       class="shrink-0 pb-3 transition-colors {{ request()->routeIs('user.dashboard') ? 'border-b-2 border-accent text-accent' : 'text-muted hover:text-ink' }}">
        Ringkasan
    </a>
    <a href="{{ route('user.events.index') }}"
       class="shrink-0 pb-3 transition-colors {{ request()->routeIs('user.events.*') ? 'border-b-2 border-accent text-accent' : 'text-muted hover:text-ink' }}">
        Pendaftaran event
    </a>
    <a href="{{ route('user.aspirations.index') }}"
       class="shrink-0 pb-3 transition-colors {{ request()->routeIs('user.aspirations.*') ? 'border-b-2 border-accent text-accent' : 'text-muted hover:text-ink' }}">
        Aspirasi
    </a>
    <a href="{{ route('events.index') }}"
       class="ml-auto hidden shrink-0 pb-3 text-muted transition-colors hover:text-ink sm:inline-block">
        Jelajahi katalog event
    </a>
</nav>