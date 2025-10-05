<?php

namespace App\Http\Controllers;

use App\Models\Petugas;
use App\Models\Manager;

class UserAccountController extends Controller
{
    public function index()
    {
        // Ambil semua data petugas dan manager
        $petugas = Petugas::all();
        $managers = Manager::all();

        return view('user_accounts.index', compact('petugas', 'managers'));
    }
}
