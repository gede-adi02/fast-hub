<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Terjadi Kesalahan') - FASTHub</title>

    @include('partials.theme-script')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-canvas text-ink">
    <header class="border-b border-line bg-surface">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 text-ink">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-md bg-accent text-xs font-bold text-accent-ink">
                    FH
                </span>
                <span class="text-base font-bold tracking-tight">FASTHub</span>
            </a>
            @include('partials.theme-toggle')
        </div>
    </header>

    <main class="flex flex-1 items-center justify-center px-4 py-16 sm:px-6">
        <div class="w-full max-w-md space-y-5 text-center">
            <p class="text-4xl font-bold tabular-nums text-accent">@yield('code')</p>
            <h1 class="text-2xl font-bold tracking-tight text-ink">@yield('heading')</h1>
            <p class="text-sm leading-relaxed text-muted">@yield('message')</p>
            <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                @yield('extra_action')
                <a href="{{ url('/') }}" class="rounded-md bg-accent px-4 py-2 text-sm font-semibold text-accent-ink transition-colors hover:bg-accent-hover">
                    Kembali ke beranda
                </a>
                <button type="button" onclick="history.back()" class="rounded-md border border-line bg-surface px-4 py-2 text-sm font-medium text-ink transition-colors hover:bg-subtle">
                    Halaman sebelumnya
                </button>
            </div>
        </div>
    </main>

    @include('partials.theme-handler')
</body>
</html>