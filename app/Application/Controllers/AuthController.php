<?php

namespace App\Application\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends BaseController
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect($this->dashboardPathFor(Auth::user()->role));
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Username atau password salah.']);
        }

        $request->session()->regenerate();
        $user = Auth::user();

        return redirect($this->dashboardPathFor($user->role))
            ->with('toast_success', "Selamat datang, {$user->nama_lengkap}.");
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('toast_info', 'Anda telah keluar dari portal.');
    }

    private function dashboardPathFor(string $role): string
    {
        return match ($role) {
            'admin' => route('admin.dashboard'),
            'marketing' => route('marketing.dashboard'),
            'produksi' => route('produksi.dashboard'),
            default => route('landing'),
        };
    }
}
