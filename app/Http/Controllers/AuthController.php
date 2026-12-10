<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\StaffLoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }
    public function showRegister() { return view('auth.register'); }
    public function showStaffLogin() { return view('auth.staff-login'); }

    public function login(LoginRequest $r)
    {
        $ok = Auth::attempt([
            'email' => $r->email, 'password' => $r->password, 'role' => 'pelanggan', 'status' => 'aktif',
        ], $r->boolean('remember'));

        if (! $ok) {
            return back()->withInput($r->only('email'))
                ->withErrors(['email' => 'Email atau PIN salah, atau akun tidak aktif.']);
        }

        return $this->finish($r, route('home'));
    }

    public function staffLogin(StaffLoginRequest $r)
    {
        $field = filter_var($r->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $credentials = [$field => $r->login, 'password' => $r->password, 'role' => $r->role, 'status' => 'aktif'];
        if ($r->role === 'owner') {
            $credentials['sipa_number'] = $r->sipa_number;
        }

        if (! Auth::attempt($credentials)) {
            return back()->withInput($r->only('login', 'role'))
                ->withErrors(['login' => 'Data login tidak cocok atau akun tidak aktif.']);
        }

        return $this->finish($r, route('dashboard'));
    }

    public function register(RegisterRequest $r)
    {
        $name = Str::title(str_replace(['.', '_', '-'], ' ', Str::before($r->email, '@')));
        $user = User::create(['name' => $name, 'email' => $r->email, 'password' => $r->password, 'role' => 'pelanggan']);

        Auth::login($user);
        $r->session()->regenerate();

        return redirect()->route('home')->with('success', 'Akun berhasil dibuat. Lengkapi data diri saat memesan.');
    }

    public function logout(Request $r)
    {
        $wasStaff = $r->user()?->isStaff();
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect($wasStaff ? route('staff.login') : route('welcome'));
    }

    private function finish(Request $r, string $default)
    {
        $r->session()->regenerate();
        $r->user()->update(['last_login_at' => now()]);

        return redirect()->intended($default);
    }
}
