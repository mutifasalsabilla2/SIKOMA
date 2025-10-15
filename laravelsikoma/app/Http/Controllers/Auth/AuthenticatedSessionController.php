<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request)
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = $request->user();

        // Jika request dari API (expects JSON), kembalikan JSON agar tidak redirect (hindari CORS)
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Login berhasil',
                'role' => $user->role,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ],
            ]);
        }

        if ($user->role === 'admin') {
            return redirect()->route('admin');
        } elseif ($user->role === 'superadmin') {
            return redirect()->route('superadmin');
        }


        // Jika role tidak dikenali, logout dan kembali ke login dengan error
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->withErrors(['email' => 'Akun Anda tidak memiliki akses.']);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('login');
    }

    /**
     * Handle API login and always return JSON without redirects.
     */
    public function storeApi(LoginRequest $request)
    {
        $request->authenticate();
        $request->session()->regenerate();

        $user = $request->user();

        \Log::info('API Login successful', [
            'user_id' => $user->id,
            'user_role' => $user->role,
            'session_id' => $request->session()->getId(),
        ]);

        return response()->json([
            'message' => 'Login berhasil',
            'role' => $user->role,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
        ]);
    }
}
