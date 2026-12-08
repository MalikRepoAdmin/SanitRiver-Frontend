<?php

namespace App\Http\Controllers;

use App\Services\SanitRiverApi;
use Illuminate\Http\Request;


class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('api_token')) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        // Tentukan endpoint berdasarkan role yang dipilih (default: user)
        $role = $request->input('role', 'user');
        $endpoint = $role === 'admin' ? '/auth/login-admin' : '/auth/login-user';

        $response = SanitRiverApi::client()->post($endpoint, [
            'login' => $request->login,
            'password' => $request->password,
        ]);

        if ($response->failed()) {
            $message = $response->json('message', 'Login gagal. Periksa kembali akun Anda.');

            return back()
                ->withInput($request->only('login', 'role'))
                ->withErrors(['login' => $message]);
        }

        $data = $response->json('data');

        session([
            'api_token' => $data['token'],
            'auth_role' => $role,
            'auth_user' => $data[$role] ?? [],
        ]);

        if ($role === 'admin'){
            return redirect()->route('admin.dashboard')->with('success', $response->json('message', 'Login berhasil!'));
        }
        return redirect()->route('dashboard')->with('success', $response->json('message', 'Login berhasil!'));
    }

    public function showRegister()
    {
        if (session()->has('api_token')) {
            return redirect()->route('dashboard');
        }

        return view('auth.register');
    }

    public function register(Request $request)
    {
        $response = SanitRiverApi::client()->post('/auth/register-user', $request->all());

        if ($response->status() === 422) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors($response->json('errors', []));
        }

        if ($response->failed()) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['general' => $response->json('message', 'Registrasi gagal.')]);
        }

        $data = $response->json('data');

        session([
            'api_token' => $data['token'],
            'auth_role' => 'user',
            'auth_user' => $data['user'] ?? [],
        ]);

        return redirect()->route('dashboard')->with('success', $response->json('message', 'Registrasi berhasil!'));
    }

    public function logout(Request $request)
    {
        $role = session('auth_role', 'user');
        $endpoint = $role === 'admin' ? '/auth/logout-admin' : '/auth/logout-user';

        // Hapus token di server Backend
        SanitRiverApi::client()->post($endpoint);

        // Bersihkan session di Frontend
        $request->session()->forget(['api_token', 'auth_role', 'auth_user']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda berhasil logout.');
    }
}
