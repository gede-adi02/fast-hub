<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $throttleKey = Str::transliterate(Str::lower($validated['email']).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withErrors(['email' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik."])
                ->onlyInput('email');
        }

        $user = User::where('email', $validated['email'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password_hash)) {
            RateLimiter::hit($throttleKey, 60);

            return back()
                ->withErrors(['email' => 'Email atau password tidak sesuai.'])
                ->onlyInput('email');
        }

        if (! $user->isActive()) {
            RateLimiter::hit($throttleKey, 60);

            return back()
                ->withErrors(['email' => 'Akun Anda sedang nonaktif. Silakan hubungi Admin.'])
                ->onlyInput('email');
        }

        RateLimiter::clear($throttleKey);
        Auth::login($user);
        $request->session()->regenerate();

        $default = $user->isAdmin()
            ? route('admin.dashboard')
            : route('user.dashboard');

        return redirect()->to($this->intendedUrlFor($request, $user, $default));
    }

    /**
     * Halaman yang dituju sebelum login (disimpan otomatis oleh Laravel), atau dashboard
     * bila tidak ada. URL tujuan diabaikan jika bukan halaman internal, merupakan halaman
     * login/registrasi/logout, atau menuntut role yang berbeda dengan akun yang masuk
     * (supaya User tidak berakhir di halaman Admin dan mendapat 403, atau sebaliknya).
     */
    private function intendedUrlFor(Request $request, User $user, string $default): string
    {
        $intended = $request->session()->pull('url.intended');

        if (! is_string($intended) || $intended === '') {
            return $default;
        }

        $base = url('/');

        if ($intended !== $base && ! str_starts_with($intended, $base.'/')) {
            return $default;
        }

        try {
            $route = Route::getRoutes()->match(Request::create($intended, 'GET'));
        } catch (Throwable) {
            return $default;
        }

        if (in_array($route->getName(), ['login', 'login.attempt', 'register', 'register.store', 'logout'], true)) {
            return $default;
        }

        foreach ($route->gatherMiddleware() as $middleware) {
            if (is_string($middleware) && str_starts_with($middleware, 'role:')) {
                $allowedRoles = explode(',', substr($middleware, 5));

                if (! in_array($user->role->value, $allowedRoles, true)) {
                    return $default;
                }
            }
        }

        return $intended;
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        User::create([
            'nim' => $validated['nim'],
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'study_program' => $validated['study_program'],
            'password_hash' => $validated['password'],
            'role' => Role::USER,
            'is_active' => true,
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Registrasi berhasil! Silakan login dengan akun Anda.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}