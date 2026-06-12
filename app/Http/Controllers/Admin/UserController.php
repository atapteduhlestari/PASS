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
        $users = User::with(['sbuKoordinator', 'partner.sbuKoordinator'])->latest()->paginate(10);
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
        'password' => 'required|min:8|confirmed',
        'role'     => 'required|in:admin_pusat,sbu_koordinator,partner,admin_proyek',
        'sbu_id'   => 'nullable|required_if:role,sbu_koordinator',
        'partner_id' => 'nullable|required_if:role,partner',
    ]);

    // Tentukan partner_id atau sbu_id berdasarkan role
    $sbu_id = null;
    $partner_id = null;
    
    if ($request->role == 'sbu_koordinator') {
        $sbu_id = $request->sbu_id;
        } elseif ($request->role == 'partner') {
            $partner_id = $request->partner_id;
            $sbu_id = $request->partner_id;
    }

    User::create([
        'name'       => $request->name,
        'email'      => $request->email,
        'password'   => Hash::make($request->password),
        'role'       => $request->role,
        'sbu_id'     => $sbu_id,
        'partner_id' => $partner_id,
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
    // 🔥 LOG 1: Data masuk
    \Log::info('UPDATE USER - Request data:', $request->all());

    $request->validate([
        'name'       => 'required|string|max:255',
        'email'      => 'required|email|unique:users,email,' . $user->id,
        'password'   => 'nullable|min:8|confirmed',
        'role'       => 'required|in:admin_pusat,admin_proyek,sbu_koordinator,partner',
        'sbu_id'     => 'nullable|required_if:role,sbu_koordinator',
        'partner_id' => 'nullable|required_if:role,partner',
    ]);

    // 🔥 LOG 2: Setelah validasi
    \Log::info('UPDATE USER - After validation, role: ' . $request->role);
    \Log::info('UPDATE USER - sbu_id: ' . $request->sbu_id);
    \Log::info('UPDATE USER - partner_id: ' . $request->partner_id);

    $data = [
        'name'       => $request->name,
        'email'      => $request->email,
        'role'       => $request->role,
        'sbu_id'     => $request->role === 'sbu_koordinator' ? $request->sbu_id : null,
        'sbu_id'     => $request->role === 'partner' ? $request->sbu_id : null,
        'partner_id' => $request->role === 'partner' ? $request->sbu_id : null,
    ];

    // 🔥 LOG 3: Data yang akan diupdate
    \Log::info('UPDATE USER - Data to update:', $data);

    if ($request->filled('password')) {
        $data['password'] = Hash::make($request->password);
        \Log::info('UPDATE USER - Password changed');
    }

    $user->update($data);

    // 🔥 LOG 4: User setelah update
    \Log::info('UPDATE USER - User updated, ID: ' . $user->id . ', Role: ' . $user->role);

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
    public function search(Request $request)
{
    $search = $request->get('search');
    
    $users = User::with(['sbuKoordinator', 'partner.sbuKoordinator', 'partner.kabupaten', 'partner.provinsi'])
        ->when($search, function($query, $search) {
            return $query->where('name', 'LIKE', "%{$search}%")
                         ->orWhere('email', 'LIKE', "%{$search}%");
        })
        ->latest()
        ->get();
    
    $usersData = $users->map(function($user) {
        // Ambil SBU
        $sbuName = '-';
        if ($user->role == 'sbu_koordinator' && $user->sbuKoordinator) {
            $sbuName = $user->sbuKoordinator->nama_sbu;
        } elseif ($user->role == 'partner' && $user->partner && $user->partner->sbuKoordinator) {
            $sbuName = $user->partner->sbuKoordinator->nama_sbu;
        }
        
        // Ambil partner
        $partnerName = '-';
        if ($user->role == 'partner' && $user->partner) {
            $partnerName = $user->partner->nama_perusahaan;
        }
        
        // Ambil wilayah
        $partnerWilayah = '-';
        if ($user->role == 'partner' && $user->partner) {
            $kodeWilayah = $user->partner->kabupaten_id ?? '';
            $kabupaten = $user->partner->kabupaten->nama ?? '-';
            $provinsi = $user->partner->provinsi->nama ?? '-';
            
            if ($kodeWilayah && $kabupaten != '-') {
                $partnerWilayah = $kodeWilayah . ' - ' . $kabupaten . ', ' . $provinsi;
            } elseif ($kabupaten != '-') {
                $partnerWilayah = $kabupaten . ', ' . $provinsi;
            }
        }
        
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'sbu_name' => $sbuName,
            'partner_name' => $partnerName,
            'partner_wilayah' => $partnerWilayah,
        ];
    });
    
    if ($request->ajax()) {
        return response()->json(['users' => $usersData]);
    }
    
    return redirect()->route('admin.users.index');
}
}
