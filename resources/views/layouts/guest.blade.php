<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Masuk') - FASTHub</title>

    @include('partials.theme-script')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas text-ink">
    <div class="grid min-h-screen lg:grid-cols-12">
        {{-- Panel konteks kiri --}}
        <aside class="hidden lg:col-span-5 lg:flex lg:flex-col lg:justify-between border-r border-line bg-accent-soft p-12">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 text-ink">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-md bg-accent text-sm font-bold text-accent-ink">
                    FH
                </span>
                <span class="text-lg font-bold tracking-tight">FASTHub</span>
            </a>

            <div class="max-w-sm space-y-4">
                <h1 class="text-3xl font-bold leading-tight tracking-tight text-ink">
                    Pusat informasi dan layanan organisasi mahasiswa FAST.
                </h1>
                <p class="text-sm leading-relaxed text-muted">
                    Pantau pengumuman resmi, jelajahi kepengurusan BEM, BPM, HMJ, dan UKM, daftar event fakultas, serta sampaikan aspirasi dari satu akun mahasiswa.
                </p>
            </div>

            <p class="text-xs text-muted">
                Fakultas Sains dan Teknologi
            </p>
        </aside>

        {{-- Kolom formulir kanan --}}
        <div class="flex flex-col lg:col-span-7">
            <div class="flex items-center justify-between px-6 py-5 sm:px-10">
                <a href="{{ route('home') }}" class="text-sm font-medium text-muted hover:text-ink">
                    Kembali ke beranda
                </a>
                @include('partials.theme-toggle')
            </div>

            <main class="flex flex-1 items-center justify-center px-6 pb-14 pt-4 sm:px-10">
                <div class="w-full max-w-md">
                    <div class="mb-8 lg:hidden">
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 text-ink">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-md bg-accent text-xs font-bold text-accent-ink">
                                FH
                            </span>
                            <span class="text-base font-bold tracking-tight">FASTHub</span>
                        </a>
                    </div>

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    @include('partials.theme-handler')
</body>
</html>