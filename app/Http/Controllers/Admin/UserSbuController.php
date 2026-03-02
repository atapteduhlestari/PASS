<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sbu;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserSbuController extends Controller
{

    public function index()
    {
        $users = User::with('sbu')
            ->where('role', 'admin_sbu')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.user-sbu.index', compact('users'));
    }

    public function create()
    {
        $sbus = Sbu::orderBy('nama_sbu')->get();
        return view('admin.user-sbu.create', compact('sbus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'sbu_id' => 'required|exists:sbus,id',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin_sbu',
            'sbu_id' => $request->sbu_id,
        ]);

        return redirect()->route('admin.sbu.index')
            ->with('success', 'Akun SBU berhasil dibuat');
    }
}
