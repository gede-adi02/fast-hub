<nav aria-label="Navigasi panel admin" class="mt-6 flex items-center gap-6 overflow-x-auto border-b border-line text-sm font-medium">
    <a href="{{ route('admin.dashboard') }}"
       class="shrink-0 pb-3 transition-colors {{ request()->routeIs('admin.dashboard') ? 'border-b-2 border-accent text-accent' : 'text-muted hover:text-ink' }}">
        Ringkasan
    </a>
    <a href="{{ route('admin.orkemas.index') }}"
       class="shrink-0 pb-3 transition-colors {{ request()->routeIs('admin.orkemas.*') ? 'border-b-2 border-accent text-accent' : 'text-muted hover:text-ink' }}">
        Orkemas
    </a>
    <a href="{{ route('admin.categories.index') }}"
       class="shrink-0 pb-3 transition-colors {{ request()->routeIs('admin.categories.*') ? 'border-b-2 border-accent text-accent' : 'text-muted hover:text-ink' }}">
        Kategori
    </a>
    @if (Route::has('admin.announcements.index'))
        <a href="{{ route('admin.announcements.index') }}"
           class="shrink-0 pb-3 transition-colors {{ request()->routeIs('admin.announcements.*') ? 'border-b-2 border-accent text-accent' : 'text-muted hover:text-ink' }}">
            Pengumuman
        </a>
    @endif
    @if (Route::has('admin.events.index'))
        <a href="{{ route('admin.events.index') }}"
           class="shrink-0 pb-3 transition-colors {{ request()->routeIs('admin.events.*') ? 'border-b-2 border-accent text-accent' : 'text-muted hover:text-ink' }}">
            Event
        </a>
    @endif
    @if (Route::has('admin.aspirations.index'))
        <a href="{{ route('admin.aspirations.index') }}"
           class="shrink-0 pb-3 transition-colors {{ request()->routeIs('admin.aspirations.*') ? 'border-b-2 border-accent text-accent' : 'text-muted hover:text-ink' }}">
            Aspirasi
        </a>
    @endif
    <a href="{{ route('admin.users.index') }}"
       class="shrink-0 pb-3 transition-colors {{ request()->routeIs('admin.users.*') ? 'border-b-2 border-accent text-accent' : 'text-muted hover:text-ink' }}">
        User
    </a>
    <a href="{{ route('admin.admins.index') }}"
       class="shrink-0 pb-3 transition-colors {{ request()->routeIs('admin.admins.*') ? 'border-b-2 border-accent text-accent' : 'text-muted hover:text-ink' }}">
        Admin
    </a>
</nav>