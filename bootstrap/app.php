<?php

use App\Http\Middleware\EnsureAccountIsActive;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'active' => EnsureAccountIsActive::class,
            'role' => RoleMiddleware::class,
        ]);

        $middleware->redirectUsersTo(function (Request $request): string {
            return $request->user()?->isAdmin()
                ? route('admin.dashboard')
                : route('user.dashboard');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Sesi habis / token CSRF kedaluwarsa (Laravel mengubahnya menjadi HttpException 419).
        // Pengguna diarahkan dengan pesan ramah, bukan halaman "Page Expired".
        $exceptions->render(function (HttpException $e, Request $request) {
            if ($e->getStatusCode() !== 419 || $request->expectsJson()) {
                return null;
            }

            // Sesi masih valid tetapi token tidak cocok (misalnya tab lama).
            if ($request->user()) {
                return back()->with(
                    'error',
                    $request->routeIs('logout')
                        ? 'Gagal keluar karena halaman sudah kedaluwarsa. Muat ulang halaman, lalu coba lagi.'
                        : 'Halaman sudah kedaluwarsa. Silakan ulangi tindakan Anda.',
                );
            }

            // Sesi sudah habis: pengguna praktis sudah keluar.
            if ($request->routeIs('logout')) {
                return redirect()->route('login')
                    ->with('success', 'Sesi Anda sudah berakhir, jadi Anda otomatis telah keluar.');
            }

            // guest() menyimpan halaman sebelumnya agar pengguna kembali ke sana setelah login.
            return redirect()->guest(route('login'))
                ->with('error', 'Sesi Anda telah berakhir. Silakan masuk kembali.');
        });

        // Ukuran request melebihi post_max_size di php.ini (biasanya karena file terlalu besar).
        $exceptions->render(function (PostTooLargeException $e, Request $request) {
            if ($request->expectsJson()) {
                return null;
            }

            return back()->with(
                'error',
                'Ukuran file terlalu besar sehingga ditolak server. Gunakan file yang lebih kecil '
                .'(lampiran maksimal 5 MB, logo maksimal 2 MB). Jika file sudah sesuai batas, '
                .'naikkan post_max_size dan upload_max_filesize di php.ini.',
            );
        });
    })->create();
