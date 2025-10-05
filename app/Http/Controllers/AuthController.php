<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Petugas;
use App\Models\Manager;
use App\Models\Level;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
{
    $request->validate([
        'username' => 'required',
        'password' => 'required',
        'role'     => 'required|in:petugas,manager',
    ], [
        'username.required' => 'Username wajib diisi.',
        'password.required' => 'Password wajib diisi.',
        'role.required'     => 'Role harus dipilih.',
        'role.in'           => 'Role hanya boleh Petugas atau Manager.',
    ]);

    $user = null;

    if ($request->role === 'petugas') {
        $user = Petugas::where('username', $request->username)->first();
    } elseif ($request->role === 'manager') {
        $user = Manager::where('username', $request->username)->first();
    }

    // Jika username tidak ditemukan
    if (!$user) {
        return back()->withErrors([
            'username' => 'Username tidak ditemukan.',
        ])->withInput();
    }

    // Jika password salah
    if (!Hash::check($request->password, $user->password)) {
        return back()->withErrors([
            'password' => 'Password yang Anda masukkan salah.',
        ])->withInput();
    }

    // Jika berhasil login
    Session::put('login', true);
    Session::put('level', $request->role);
    Session::put('user', $user);

    if ($request->role === 'petugas') {
        return redirect('/petugas/dashboard')->with('success', 'Berhasil login sebagai ' . $request->role);
    } elseif ($request->role === 'manager') {
        return redirect('/manager/dashboard')->with('success', 'Berhasil login sebagai ' . $request->role);
    }
}


    public function logout()
    {
        Session::flush();
        return redirect('/login');
    }

    public function showRegisterForm()
    {
        $levels = Level::all();
        return view('auth.register', compact('levels'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama_user' => 'required',
            'username' => 'required|unique:petugas,username|unique:managers,username',
            'password' => 'required|min:4|confirmed',
            'level'    => 'required|exists:levels,id_level',
        ]);

        // Cari level berdasarkan id_level yang dipilih user
        $level = Level::find($request->level);

        if (!$level) {
            return back()->withErrors(['level' => 'Level tidak valid.']);
        }

        $data = [
            'nama_user' => $request->nama_user,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'level'    => $request->level,
        ];

        // Simpan ke tabel sesuai nama level
        if (strtolower($level->level) === 'petugas') {
            Petugas::create($data);
        } elseif (strtolower($level->level) === 'manager') {
            Manager::create($data);
        } else {
            return back()->withErrors(['level' => 'Level tidak dikenali.']);
        }

        return redirect('/login')->with('success', 'Registrasi berhasil, silakan login.');
    }

}
