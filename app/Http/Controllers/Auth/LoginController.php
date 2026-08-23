<?php

// app/Http/Controllers/Auth/LoginController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function showForm()
    {
        if (session()->has('user')) {
            return session('user.role') === 'petugas'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('home');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'nis'      => ['required'],
            'password' => ['required'],
        ]);

        // Dummy accounts — diganti query DB saat backend ready
        $accounts = [
            '14146'   => ['password' => 'password', 'user' => [
                'id'    => '14146',
                'nama'  => 'Altaf Azka',
                'kelas' => 'XII RPL 1',
                'role'  => 'siswa',
            ]],
            'petugas' => ['password' => 'password', 'user' => [
                'id'    => 'PTG-01',
                'nama'  => 'Petugas Perpustakaan',
                'kelas' => null,
                'role'  => 'petugas',
            ]],
        ];

        $account = $accounts[$credentials['nis']] ?? null;

        if (!$account || $account['password'] !== $credentials['password']) {
            return back()
                ->withErrors(['nis' => 'NIS atau password salah.'])
                ->onlyInput('nis');
        }

        session(['user' => $account['user']]);

        return $account['user']['role'] === 'petugas'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('home');
    }

    public function logout()
    {
        session()->forget('user');
        session()->invalidate();
        session()->regenerateToken();

        return redirect()->route('login');
    }
}
