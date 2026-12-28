<?php

namespace App\Http\Controllers;

use App\Models\AlumniAccount;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AlumniAuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::guard('alumni')->check()) {
            return redirect()->route('alumni.documents');
        }

        return view('alumni.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::guard('alumni')->attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email atau password alumni tidak sesuai.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('alumni.documents'));
    }

    public function showRegistration(): View|RedirectResponse
    {
        if (Auth::guard('alumni')->check()) {
            return redirect()->route('alumni.documents');
        }

        return view('alumni.auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc,dns', 'max:255', 'unique:alumni_accounts,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'password_confirmation' => ['required', 'string'],
        ]);

        $account = AlumniAccount::create($data);
        Auth::guard('alumni')->login($account);
        $request->session()->regenerate();

        return redirect()->route('alumni.documents')
            ->with('status', 'Akun berhasil dibuat. Anda sekarang dapat mengakses dokumen alumni.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('alumni')->logout();
        $request->session()->regenerate();
        $request->session()->regenerateToken();

        return redirect()->route('alumni.login');
    }
}
