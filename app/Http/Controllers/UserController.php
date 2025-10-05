<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Petugas;
use App\Models\Manager;

class UserController extends Controller
{

    // Tampilkan daftar semua user
    public function index()
    {
        $petugas = Petugas::all()->map(function ($item) {
            $item->level = 'petugas';
            return $item;
        });

        $managers = Manager::all()->map(function ($item) {
            $item->level = 'manager';
            return $item;
        });

        $users = $petugas->concat($managers);

        return view('users.index', compact('users'));
    }

    // Form tambah user
    public function create()
    {
        // Kirim variabel level agar form create bisa memilih role
        return view('users.create');
    }

    // Simpan user baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_user' => 'required|string|max:255',
            'username'  => 'required|string|max:255|unique:petugas,username|unique:managers,username',
            'password'  => 'required|string|min:6',
            'level'     => 'required|in:petugas,manager',
        ]);

        $data = [
            'nama_user' => $request->nama_user,
            'username'  => $request->username,
            'password'  => Hash::make($request->password),
        ];

        if ($request->level === 'manager') {
            Manager::create($data);
        } else {
            Petugas::create($data);
        }

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan.');
    }

    // Form edit user
    public function edit($level, $id)
    {
        $user = $level === 'manager'
            ? Manager::findOrFail($id)
            : Petugas::findOrFail($id);

        return view('users.edit', compact('user', 'level'));
    }

    // Update data user
    public function update(Request $request, $level, $id)
    {
        $model = $level === 'manager'
            ? Manager::findOrFail($id)
            : Petugas::findOrFail($id);

        $request->validate([
            'nama_user' => 'required|string|max:255',
            'username'  => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) use ($id, $level) {
                    $existsInPetugas = Petugas::where('username', $value)
                        ->where('id_user', '!=', $id)
                        ->exists();
                    $existsInManager = Manager::where('username', $value)
                        ->where('id_user', '!=', $id)
                        ->exists();

                    if ($existsInPetugas || $existsInManager) {
                        $fail('Username sudah digunakan.');
                    }
                },
            ],
            'password'  => 'nullable|string|min:6',
        ]);

        $model->nama_user = $request->nama_user;
        $model->username  = $request->username;
        if ($request->filled('password')) {
            $model->password = Hash::make($request->password);
        }
        $model->save();

        return redirect()->route('users.index')->with('success', 'User berhasil diupdate.');
    }

    // Hapus user
    public function destroy($level, $id)
    {
        $model = $level === 'manager'
            ? Manager::findOrFail($id)
            : Petugas::findOrFail($id);

        $model->delete();

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }
}
