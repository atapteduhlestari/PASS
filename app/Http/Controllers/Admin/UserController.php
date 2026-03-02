<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\SbuKoordinator;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * LIST USER
     */
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        return view('admin.users.index', compact('users'));
    }

    /**
     * FORM CREATE
     */
    public function create()
    {
        $sbus = SbuKoordinator::all(); 
        $partners = Partner::all();
        return view('admin.users.create', compact('sbus', 'partners'));
    }

    /**
     * SIMPAN USER BARU
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'role'     => 'required|in:admin_pusat,sbu_koordinator,partner',
            'sbu_id'   => 'nullable|required_if:role,sbu_koordinator,partner',
        ]);


        $sbu_id = in_array($request->role, [User::ROLE_SBU, User::ROLE_PARTNER])
            ? $request->sbu_id
            : null;


        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            'sbu_id'   => $sbu_id,
        ]);


        return redirect()->route('admin.users.index')->with('success', 'User berhasil dibuat');
    }

    /**
     * FORM EDIT
     */
    public function edit(User $user)
    {
        $sbus = SbuKoordinator::all();
        $partners = Partner::all(); // <-- TAMBAH INI

        return view('admin.users.edit', compact('user', 'sbus', 'partners'));
    }



    /**
     * UPDATE USER
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'role'     => 'required|in:admin_pusat,sbu_koordinator,partner',
            'sbu_id'   => 'nullable|required_if:role,sbu_koordinator,partner',
        ]);


        $data = [
            'name'   => $request->name,
            'email'  => $request->email,
            'role'   => $request->role,
            'sbu_id' => in_array($request->role, [User::ROLE_SBU, User::ROLE_PARTNER])
                ? $request->sbu_id
                : null,

        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil diperbarui');
    }

    /**
     * HAPUS USER
     */
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus');
    }
}
