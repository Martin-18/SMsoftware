<?php

namespace App\Http\Controllers;

use App\Mail\AdminLoginAlert;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;
use Throwable;

class AdminController extends Controller
{
    /**
     * Intentos fallidos permitidos por IP en 24 horas (además del límite de 5 por minuto de la ruta).
     */
    private const MAX_FAILED_ATTEMPTS_PER_DAY = 20;

    public function showLoginForm(): View|RedirectResponse
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.services');
        }

        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'string'],
        ]);

        $dailyKey = 'admin-login-day:'.$request->ip();

        if (RateLimiter::tooManyAttempts($dailyKey, self::MAX_FAILED_ATTEMPTS_PER_DAY)) {
            return back()->withErrors(['password' => 'Demasiados intentos fallidos. Intenta de nuevo mañana.']);
        }

        if (! $this->passwordMatches($request->string('password')->toString())) {
            RateLimiter::hit($dailyKey, 60 * 60 * 24);

            return back()->withErrors(['password' => 'Contraseña incorrecta']);
        }

        RateLimiter::clear($dailyKey);
        $request->session()->regenerate();
        $request->session()->put('admin_logged_in', true);

        $this->sendLoginAlert($request);

        return redirect()->route('admin.services');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('admin_logged_in');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    /**
     * Usa la contraseña cifrada (ADMIN_PASSWORD_HASH) si existe; si no, la de texto (ADMIN_PASSWORD).
     */
    private function passwordMatches(string $password): bool
    {
        $hash = (string) config('app.admin_password_hash');

        if ($hash !== '') {
            try {
                return Hash::check($password, $hash);
            } catch (Throwable $exception) {
                // Un hash mal pegado en el .env no debe abrir el panel ni romper la página.
                report($exception);

                return false;
            }
        }

        $plainPassword = (string) config('app.admin_password');

        return $plainPassword !== '' && hash_equals($plainPassword, $password);
    }

    /**
     * Avisa por correo cada vez que alguien entra al panel; si el correo falla, el ingreso sigue.
     */
    private function sendLoginAlert(Request $request): void
    {
        try {
            Mail::to(config('mail.from.address'))->send(new AdminLoginAlert(
                ip: (string) $request->ip(),
                userAgent: (string) $request->userAgent(),
                loggedInAt: now('America/Bogota'),
            ));
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
