<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin() {
        return view('auth.login');
    }
    public function login(Request $request) {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            if (auth()->user()->role == 'owner') {
                return redirect()->intended('/owner/dashboard');
            }
            return redirect()->intended('/kasir/penjualan');
        }
        return back()->withErrors([
            'username' => 'Username atau password salah!',
        ])->onlyInput('username');
    }
    public function showRegister() {
        return view('auth.register');
    }
    public function register(Request $request) {
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users',
            'password' => 'required|min:3',
            'role' => 'required',
        ]);
        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'stasiun_tugas' => $request->stasiun_tugas,
        ]);
        return redirect('/login')->with('success', 'Registrasi Berhasil! Silakan Login.');
    }
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}

