<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Partner;
use Illuminate\Support\Facades\DB;
use App\Models\SbuKoordinator;
use App\Models\CustomerType;
use App\Models\WilayahIndo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
    $user = Auth::user();
    $isAdmin = $user->role === 'admin_pusat';
    $isSbu = $user->role === 'sbu_koordinator';
    $isPartner = $user->role === 'partner';
    
    $query = Customer::with(['customerType', 'sbuKoordinator', 'partner', 'partner.provinsi', 'partner.kabupaten']);
    
    // =====================================================
    // SEARCH (semua role bisa search)
    // =====================================================
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('customer_name', 'ilike', "%{$search}%")
              ->orWhere('email', 'ilike', "%{$search}%")
              ->orWhere('phone', 'ilike', "%{$search}%")
              ->orWhere('address', 'ilike', "%{$search}%")
              ->orWhere('company_name', 'ilike', "%{$search}%");
        });
    }
    
    // =====================================================
    // ADMIN PUSAT
    // =====================================================
    if ($isAdmin) {
        // Filter SBU
        if ($request->filled('sbu_id')) {
            $query->where('sbu_koordinator_id', $request->sbu_id);
        }
        
        // Filter Partner
        if ($request->filled('partner_id')) {
            $query->where('partner_id', $request->partner_id);
        }
        
        // Filter Provinsi (berdasarkan provinsi partner)
        if ($request->filled('provinsi_id')) {
            $query->whereHas('partner', function($q) use ($request) {
                $q->where('provinsi_id', $request->provinsi_id);
            });
        }
        
        // Filter Kabupaten (berdasarkan kabupaten partner)
        if ($request->filled('kabupaten_id')) {
            $query->whereHas('partner', function($q) use ($request) {
                $q->where('kabupaten_id', $request->kabupaten_id);
            });
        }
        if ($request->filled('tanggal_lahir')) {
    $query->whereDate('tgl_lahir', $request->tanggal_lahir);
}
        // Data untuk filter
        $sbus = SbuKoordinator::orderBy('nama_sbu')->get();
        
        $partners = Partner::when($request->filled('sbu_id'), function($q) use ($request) {
            $q->where('sbu_koordinator_id', $request->sbu_id);
        })->orderBy('nama_perusahaan')->get();
        
        $provinsis = WilayahIndo::where('tipe', 'provinsi')->orderBy('nama')->get();
        $allKabupatens = WilayahIndo::where('tipe', 'kabkota')->orderBy('nama')->get();
        
        $customers = $query->latest()->paginate($request->per_page ?? 10);
        $allPartners = Partner::with(['provinsi', 'kabupaten'])
    ->orderBy('nama_perusahaan')
    ->get();
        return view('customers.index', compact(
    'customers', 'sbus', 'partners', 'provinsis', 'allKabupatens', 'allPartners',
    'isAdmin', 'isSbu', 'isPartner'
));

    }
    
    // =====================================================
    // SBU KOORDINATOR
    // =====================================================
    if ($isSbu) {
        $sbu = $user->sbuKoordinator;
        
        if (!$sbu) {
            return redirect()->route('dashboard')->with('error', 'Akun SBU Anda belum terhubung dengan data SBU Koordinator.');
        }
        
        // Filter berdasarkan SBU ini
        $query->where('sbu_koordinator_id', $sbu->id);
        
        // Filter Partner
        if ($request->filled('partner_id')) {
            $query->where('partner_id', $request->partner_id);
        }
        
        // Filter Provinsi (berdasarkan provinsi partner milik SBU)
        if ($request->filled('provinsi_id')) {
            $query->whereHas('partner', function($q) use ($request) {
                $q->where('provinsi_id', $request->provinsi_id);
            });
        }
        
        // Filter Kabupaten (berdasarkan kabupaten partner milik SBU)
        if ($request->filled('kabupaten_id')) {
            $query->whereHas('partner', function($q) use ($request) {
                $q->where('kabupaten_id', $request->kabupaten_id);
            });
        }
        if ($request->filled('tanggal_lahir')) {
    $query->whereDate('tgl_lahir', $request->tanggal_lahir);
}
        
        // Data untuk filter SBU (hanya provinsi & kabupaten milik SBU)
        $sbuProvinsiIds = DB::table('sbu_koordinator_wilayah')
            ->where('sbu_koordinator_id', $sbu->id)
            ->pluck('provinsi_id')
            ->toArray();
        
        $sbuProvinsis = WilayahIndo::whereIn('id', $sbuProvinsiIds)
            ->where('tipe', 'provinsi')
            ->orderBy('nama')
            ->get();
        
        $sbuKabupatens = WilayahIndo::whereIn('parent_id', $sbuProvinsiIds)
            ->where('tipe', 'kabkota')
            ->orderBy('nama')
            ->get();
        
        $sbuPartners = Partner::where('sbu_koordinator_id', $sbu->id)
            ->orderBy('nama_perusahaan')
            ->get();
        
        $customers = $query->latest()->paginate($request->per_page ?? 10);
        $allPartners = Partner::where('sbu_koordinator_id', $sbu->id)
    ->with(['provinsi', 'kabupaten'])
    ->orderBy('nama_perusahaan')
    ->get();
      return view('customers.index', compact(
    'customers', 'sbuProvinsis', 'sbuKabupatens', 'sbuPartners', 'allPartners',
    'isAdmin', 'isSbu', 'isPartner'
));
    }
    
    // =====================================================
    // PARTNER
    // =====================================================
    if ($isPartner) {
        $partner = $user->partner;
        
        if (!$partner) {
            return redirect()->route('dashboard')->with('error', 'Akun Anda belum terhubung dengan data Partner.');
        }
        if ($request->filled('tanggal_lahir')) {
    $query->whereDate('tgl_lahir', $request->tanggal_lahir);
}
        
        // Filter berdasarkan partner ini
        $query->where('partner_id', $partner->id);
        
        $customers = $query->latest()->paginate($request->per_page ?? 10);
        
        return view('customers.index', compact('customers', 'isAdmin', 'isSbu', 'isPartner', 'partner'));
    }
    
    // Role tidak dikenal
    return redirect()->route('dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
}
    /**
     * Show the form for creating a new resource.
     */
   public function create()
{
    $user = Auth::user();
    $role = $user->role;
    
    // Jika admin pusat
    if ($role === 'admin_pusat') {
        $sbus = SbuKoordinator::all();
        $partners = Partner::all();
        $categories = CustomerType::select('category')
            ->distinct()
            ->orderBy('category')
            ->get();
        
        // Kirim $partner sebagai null untuk admin pusat
        $partner = null;
        
        return view('customers.create', compact('partners', 'categories', 'sbus', 'partner'));
    }
    
    // Jika SBU
    if ($role === 'sbu_koordinator') {
    $sbu = $user->sbuKoordinator;
    
    if (!$sbu) {
        return redirect()
            ->route('dashboard')
            ->with('error', 'Akun SBU Anda belum terhubung dengan data SBU Koordinator.');
    }
    
    $sbuProvinsiIds = DB::table('sbu_koordinator_wilayah')
        ->where('sbu_koordinator_id', $sbu->id)
        ->pluck('provinsi_id')
        ->toArray();
    
    $sbuProvinsis = WilayahIndo::whereIn('id', $sbuProvinsiIds)
        ->where('tipe', 'provinsi')
        ->get();
    
    // Ambil semua kabupaten dari provinsi yang dimiliki SBU
    $sbuKabupatens = WilayahIndo::whereIn('parent_id', $sbuProvinsiIds)
        ->where('tipe', 'kabkota')
        ->get();
    
    // Ambil partner yang terkait dengan SBU ini
    $partners = Partner::where('sbu_koordinator_id', $sbu->id)->get();
    $categories = CustomerType::select('category')
        ->distinct()
        ->orderBy('category')
        ->get();
    
    return view('customers.create', compact('partners', 'categories', 'sbu', 'sbuProvinsis', 'sbuKabupatens'));
}
    
    // Jika partner
    if ($role === 'partner') {
        $partner = $user->partner;
        
        if (!$partner) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Akun Anda belum terhubung dengan data Partner.');
        }
        
        $categories = CustomerType::select('category')
            ->distinct()
            ->orderBy('category')
            ->get();
        
        return view('customers.create', compact('partner', 'categories'));
    }
    
    // Role tidak dikenal
    return redirect()
        ->route('dashboard')
        ->with('error', 'Anda tidak memiliki akses ke halaman ini.');
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $user = Auth::user();
    $role = $user->role;
    
    // Validasi dasar untuk semua role
    $validated = $request->validate([
        'company_name' => 'required|string|max:255',
        'customer_name' => 'required|string|max:255',
        'customer_type_id' => 'required|exists:customer_types,id',
        'email' => 'required|email|max:255',
        'phone' => 'required|string|max:20',
        'address' => 'required|string',
        'npwp' => 'nullable|string|max:30',
        'tgl_lahir' => 'nullable|date|max:30',
        'latitude' => 'nullable|numeric',
        'longitude' => 'nullable|numeric',
        'maps_address' => 'nullable|string',
        'provinsi_id' => 'nullable|exists:wilayah_indo,id',
        'kabupaten_id' => 'nullable:exists:wilayah_indo,id',
    ]);
    
    // =====================================================
    // ADMIN PUSAT
    // =====================================================
    if ($role === 'admin_pusat') {
        $request->validate([
            'partner_id' => 'required|exists:partners,id',
            'sbu_koordinator_id' => 'required|exists:sbu_koordinators,id',
        ]);
        
         $customer = Customer::create([
            'partner_id' => $request->partner_id,
            'sbu_koordinator_id' => $request->sbu_koordinator_id,
            'customer_type_id' => $validated['customer_type_id'],
            'company_name' => $validated['company_name'],
            'customer_name' => $validated['customer_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'npwp' => $validated['npwp'] ?? null,
            'tgl_lahir' => $validated['tgl_lahir'] ?? null,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'maps_address' => $validated['maps_address'] ?? null,
            'provinsi_id' => $request->provinsi_id ?? null,
            'kabupaten_id' => $request->kabupaten_id ?? null,
        ]);

       return redirect()
    ->route('admin.customers.show', $customer)
    ->with('success', 'Customer berhasil ditambahkan.');
    }
    
    // =====================================================
    // SBU KOORDINATOR
    // =====================================================
    if ($role === 'sbu_koordinator') {
        $sbu = $user->sbuKoordinator;
        
        if (!$sbu) {
            return redirect()
                ->back()
                ->with('error', 'Akun SBU Anda belum terhubung dengan data SBU Koordinator.');
        }
        
        $request->validate([
            'partner_id' => 'required|exists:partners,id',
        ]);
          $customer = Customer::create([
            'partner_id' => $request->partner_id,
            'sbu_koordinator_id' => $sbu->id,
            'customer_type_id' => $validated['customer_type_id'],
            'company_name' => $validated['company_name'],
            'customer_name' => $validated['customer_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'npwp' => $validated['npwp'] ?? null,
            'tgl_lahir' => $validated['tgl_lahir'] ?? null,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'maps_address' => $validated['maps_address'] ?? null,
            'provinsi_id' => $request->provinsi_id ?? null,
            'kabupaten_id' => $request->kabupaten_id ?? null,
        ]);

       return redirect()
    ->route('sbu.customers.show', ['customer' => $customer->slug])
    ->with('success', 'Customer berhasil ditambahkan.');
    }
    
    // =====================================================
    // PARTNER
    // =====================================================
    if ($role === 'partner') {
        $partner = $user->partner;
        //   dd($request->all());

        if (!$partner) {
            return redirect()
                ->back()
                ->with('error', 'Akun Anda belum terhubung dengan data Partner.');
        }
         $customer = Customer::create([
            'partner_id' => $request->partner_id,
            'sbu_koordinator_id' => $partner->sbu_koordinator_id,
            'customer_type_id' => $validated['customer_type_id'],
            'company_name' => $validated['company_name'],
            'customer_name' => $validated['customer_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'npwp' => $validated['npwp'] ?? null,
            'tgl_lahir' => $validated['tgl_lahir'] ?? null,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'maps_address' => $validated['maps_address'] ?? null,
        ]);

      return redirect()
    ->route('partnership.customers.show', $customer->slug)
    ->with('success', 'Customer berhasil ditambahkan.');
    }
    
    // Role tidak dikenal
    return redirect()
        ->back()
        ->with('error', 'Anda tidak memiliki akses untuk menambah customer.');
}
    /**
     * Display the specified resource.
     */
    public function show(Customer $customer)
{
    $user = Auth::user();
    $role = $user->role;
    
    // Jika admin pusat, bisa lihat semua customer
    if ($role === 'admin_pusat') {
        return view('customers.show', compact('customer'));
    }
    
    // Jika SBU Koordinator, hanya bisa lihat customer yang terkait dengan SBU-nya
    if ($role === 'sbu_koordinator') {
        $sbu = $user->sbuKoordinator;
        
        if (!$sbu) {
            abort(403, 'Akun SBU tidak ditemukan.');
        }
        
        // Cek apakah customer ini berada di bawah SBU yang sama
        if ($customer->sbu_koordinator_id !== $sbu->id) {
            abort(403, 'Unauthorized access.');
        }
        
        return view('customers.show', compact('customer'));
    }
    
    // Jika partner, hanya bisa lihat customer miliknya
    if ($role === 'partner') {
        $partner = $user->partner;
        
        if (!$partner) {
            abort(403, 'Akun Partner tidak ditemukan.');
        }
        
        if ($customer->partner_id !== $partner->id) {
            abort(403, 'Unauthorized access.');
        }
        
        return view('customers.show', compact('customer'));
    }
    
    // Role tidak dikenal
    abort(403, 'Anda tidak memiliki akses.');
}
    /**
     * Show the form for editing the specified resource.
     */
   public function edit(Customer $customer)
{
    $user = Auth::user();
    $role = $user->role;
    
    // =====================================================
    // ADMIN PUSAT
    // =====================================================
    if ($role === 'admin_pusat') {
        $sbus = SbuKoordinator::all();
        $partners = Partner::all();
        
        $categories = CustomerType::select('category')
            ->distinct()
            ->orderBy('category')
            ->get();

        $types = CustomerType::where('category', $customer->customerType->category)->get();

        return view('customers.edit', compact('customer', 'sbus', 'partners', 'categories', 'types'));
    }
    
    // =====================================================
    // SBU KOORDINATOR
    // =====================================================
    if ($role === 'sbu_koordinator') {
        $sbu = $user->sbuKoordinator;
        
        if (!$sbu) {
            return redirect()
                ->back()
                ->with('error', 'Akun SBU Anda belum terhubung dengan data SBU Koordinator.');
        }
        
        // Cek apakah customer ini berada di bawah SBU yang sama
        if ($customer->sbu_koordinator_id !== $sbu->id) {
            abort(403, 'Unauthorized access.');
        }
        
        // Ambil partner yang terkait dengan SBU ini
        $partners = Partner::where('sbu_koordinator_id', $sbu->id)->get();
        
        // Ambil provinsi milik SBU
        $sbuProvinsiIds = DB::table('sbu_koordinator_wilayah')
            ->where('sbu_koordinator_id', $sbu->id)
            ->pluck('provinsi_id')
            ->toArray();
        
        $sbuProvinsis = WilayahIndo::whereIn('id', $sbuProvinsiIds)
            ->where('tipe', 'provinsi')
            ->get();
        
        $categories = CustomerType::select('category')
            ->distinct()
            ->orderBy('category')
            ->get();

        $types = CustomerType::where('category', $customer->customerType->category)->get();

        return view('customers.edit', compact('customer', 'partners', 'categories', 'types', 'sbu', 'sbuProvinsis'));
    }
    
    // =====================================================
    // PARTNER
    // =====================================================
    if ($role === 'partner') {
        $partner = $user->partner;

        if (!$partner) {
            return redirect()
                ->back()
                ->with('error', 'Akun Anda belum terhubung dengan data Partner.');
        }

        if ($customer->partner_id !== $partner->id) {
            abort(403, 'Unauthorized access.');
        }

        $categories = CustomerType::select('category')
            ->distinct()
            ->orderBy('category')
            ->get();

        $types = CustomerType::where('category', $customer->customerType->category)->get();

        return view('customers.edit', compact('customer', 'partner', 'categories', 'types'));
    }
    
    // Role tidak dikenal
    abort(403, 'Anda tidak memiliki akses.');
}
    /**
     * Update the specified resource in storage.
     */
 public function update(Request $request, Customer $customer)
{
    $user = Auth::user();
    $role = $user->role;
    
    // Validasi dasar
    $validated = $request->validate([
        'company_name' => 'required|string|max:255',
        'customer_name' => 'required|string|max:255',
        'customer_type_id' => 'required|exists:customer_types,id',
        'email' => 'required|email|max:255',
        'phone' => 'required|string|max:20',
        'address' => 'required|string',
        'npwp' => 'nullable|string|max:30',
        'tgl_lahir' => 'nullable|date|max:30',
        'latitude' => 'nullable|numeric',
        'longitude' => 'nullable|numeric',
        'maps_address' => 'nullable|string',
        'provinsi_id' => 'nullable|exists:wilayah_indo,id',
        'kabupaten_id' => 'nullable|exists:wilayah_indo,id',
    ]);
    
    // =====================================================
    // ADMIN PUSAT
    // =====================================================
    if ($role === 'admin_pusat') {
        $request->validate([
            'partner_id' => 'required|exists:partners,id',
            'sbu_koordinator_id' => 'required|exists:sbu_koordinators,id',
        ]);
        
        $customer->update([
            'partner_id' => $request->partner_id,
            'sbu_koordinator_id' => $request->sbu_koordinator_id,
            'customer_type_id' => $validated['customer_type_id'],
            'company_name' => $validated['company_name'],
            'customer_name' => $validated['customer_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'npwp' => $validated['npwp'] ?? null,
            'tgl_lahir' => $validated['tgl_lahir'] ?? null,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'maps_address' => $validated['maps_address'] ?? null,
            'provinsi_id' => $request->provinsi_id ?? null,
            'kabupaten_id' => $request->kabupaten_id ?? null,
        ]);

      return redirect()
    ->route('admin.customers.show', $customer->slug)
    ->with('success', 'Customer berhasil ditambahkan.');
    }
    
    // =====================================================
    // SBU KOORDINATOR
    // =====================================================
    if ($role === 'sbu_koordinator') {
        $sbu = $user->sbuKoordinator;
        
        if (!$sbu || $customer->sbu_koordinator_id !== $sbu->id) {
            abort(403, 'Unauthorized access.');
        }
        
        $request->validate([
            'partner_id' => 'required|exists:partners,id',
        ]);
        
        $customer->update([
            'partner_id' => $request->partner_id,
            'customer_type_id' => $validated['customer_type_id'],
            'company_name' => $validated['company_name'],
            'customer_name' => $validated['customer_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'npwp' => $validated['npwp'] ?? null,
            'tgl_lahir' => $validated['tgl_lahir'] ?? null,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'maps_address' => $validated['maps_address'] ?? null,
            'provinsi_id' => $request->provinsi_id ?? null,
            'kabupaten_id' => $request->kabupaten_id ?? null,
        ]);

       return redirect()
    ->route('sbu.customers.show', $customer->slug)
    ->with('success', 'Customer berhasil ditambahkan.');
    }
    
    // =====================================================
    // PARTNER
    // =====================================================
    if ($role === 'partner') {
        $partner = $user->partner;
        
        if (!$partner || $customer->partner_id !== $partner->id) {
            abort(403, 'Unauthorized access.');
        }
        
        $customer->update($validated);

       return redirect()
    ->route('partnership.customers.show', $customer->slug)
    ->with('success', 'Customer berhasil ditambahkan.');
    }
    
    abort(403, 'Anda tidak memiliki akses.');
}
    /**
     * Remove the specified resource from storage.
     */
   public function destroy(Customer $customer)
{
    $user = Auth::user();
    $role = $user->role;
    
    // =====================================================
    // ADMIN PUSAT
    // =====================================================
    if ($role === 'admin_pusat') {
        $customer->delete();
        
        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Customer berhasil dihapus.');
    }
    
    // =====================================================
    // SBU KOORDINATOR
    // =====================================================
    if ($role === 'sbu_koordinator') {
        $sbu = $user->sbuKoordinator;
        
        if (!$sbu) {
            return redirect()
                ->back()
                ->with('error', 'Akun SBU Anda belum terhubung dengan data SBU Koordinator.');
        }
        
        // Cek apakah customer ini berada di bawah SBU yang sama
        if ($customer->sbu_koordinator_id !== $sbu->id) {
            abort(403, 'Unauthorized access.');
        }
        
        $customer->delete();
        
        return redirect()
            ->route('sbu.customers.index')
            ->with('success', 'Customer berhasil dihapus.');
    }
    
    // =====================================================
    // PARTNER
    // =====================================================
    if ($role === 'partner') {
        $partner = $user->partner;
        
        if (!$partner) {
            return redirect()
                ->back()
                ->with('error', 'Akun Anda belum terhubung dengan data Partner.');
        }
        
        if ($customer->partner_id !== $partner->id) {
            abort(403, 'Unauthorized access.');
        }
        
        $customer->delete();
        
        return redirect()
            ->route('partnership.customers.index')
            ->with('success', 'Customer berhasil dihapus.');
    }
    
    // Role tidak dikenal
    abort(403, 'Anda tidak memiliki akses.');
}
    /**
     * AJAX: Ambil tipe berdasarkan kategori (untuk dropdown dinamis)
     */
    public function getTypesByCategory(Request $request)
    {
        $types = CustomerType::where('category', $request->category)
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($types);
    }
  public function storeAjax(Request $request)
{
    try {
        // Validasi
        $request->validate([
            'company_name' => 'required|string|max:255',
            'customer_name' => 'required|string|max:255',
            'customer_type_id' => 'required|integer|exists:customer_types,id',
            'address' => 'nullable|string',
            'partner_id' => 'nullable|integer|exists:partners,id',
            'sbu_koordinator_id' => 'nullable|integer|exists:sbu_koordinators,id',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'npwp' => 'nullable|string|max:30',
        ]);

        $customer = Customer::create([
            'company_name' => $request->company_name,
            'customer_name' => $request->customer_name,
            'customer_type_id' => $request->customer_type_id,
            'address' => $request->address,
            'partner_id' => $request->partner_id,
            'sbu_koordinator_id' => $request->sbu_koordinator_id,
            'email' => $request->email,
            'phone' => $request->phone,
            'npwp' => $request->npwp ?? null,
            'tgl_lahir' => $request->tgl_lahir ?? null,
            'user_date' => Auth::id(),
            'user_update' => Auth::id(),
        ]);

        // LOAD RELASI
        $customer->load([
            'customerType',
            'partner',
            'partner.kabupaten',
            'sbuKoordinator'
        ]);

        // Format wilayah lengkap (kode - nama kab, provinsi)
        $wilayahFormatted = '-';
        if ($customer->partner && $customer->partner->kabupaten) {
            $kabupaten = $customer->partner->kabupaten;
            $kodeWilayah = $kabupaten->id;
            $namaKabupaten = $kabupaten->nama;
            
            // Cari provinsi (2 digit pertama dari kode kabupaten)
            $kodeProvinsi = substr($kodeWilayah, 0, 2);
            $provinsi = \App\Models\WilayahIndo::where('id', $kodeProvinsi)
                ->where('tipe', 'provinsi')
                ->first();
            
            $namaProvinsi = $provinsi ? $provinsi->nama : '';
            
            // Format: kode_wilayah - Nama Kabupaten, Nama Provinsi
            $wilayahFormatted = $kodeWilayah . ' - ' . $namaKabupaten;
            if ($namaProvinsi) {
                $wilayahFormatted .= ', ' . $namaProvinsi;
            }
        }

        // AMBIL KELOMPOK DARI CUSTOMER TYPE
        $kelompok = $customer->customerType ? $customer->customerType->kelompok : '';

        return response()->json([
            'success' => true,
            'customer' => [
                'id' => $customer->id,
                'company_name' => $customer->company_name,
                'customer_name' => $customer->customer_name,
                'customer_type_id' => $customer->customer_type_id,
                'kelompok' => $kelompok,  // <-- TAMBAHKAN INI
                'customer_type' => $customer->customerType ? [
                    'id' => $customer->customerType->id,
                    'name' => $customer->customerType->name,
                    'kelompok' => $customer->customerType->kelompok,
                ] : null,
                'partner' => $customer->partner ? [
                    'id' => $customer->partner->id,
                    'nama_perusahaan' => $customer->partner->nama_perusahaan,
                    'kode_partner' => $customer->partner->kode_partner,
                ] : null,
                'sbu_koordinator' => $customer->sbuKoordinator ? [
                    'id' => $customer->sbuKoordinator->id,
                    'nama_sbu' => $customer->sbuKoordinator->nama_sbu,
                ] : null,
            ],
            'wilayah_formatted' => $wilayahFormatted,
            'message' => 'Customer berhasil ditambahkan'
        ]);
    } catch (\Exception $e) {
        Log::error('Error store customer ajax: ' . $e->getMessage());

        return response()->json([
            'success' => false,
            'message' => 'Gagal menambahkan customer: ' . $e->getMessage()
        ], 500);
    }
}
    public function getPartnersBySbu($sbuId)
{
    $partners = Partner::where('sbu_koordinator_id', $sbuId)
        ->select('id', 'kode_partner', 'nama_perusahaan')
        ->orderBy('nama_perusahaan')
        ->get();
    
    return response()->json($partners);
}
}
