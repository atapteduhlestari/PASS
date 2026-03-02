<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $partner = Auth::user()->partner;

        if (!$partner) {
            return redirect()->route('dashboard')
                ->with('error', 'Akun Anda belum terhubung dengan data Partner.');
        }

        $customers = Customer::with(['customerType', 'sbuKoordinator'])
            ->where('partner_id', $partner->id)
            ->latest()
            ->get();

        return view('customers.index', compact('customers', 'partner'));
    }





    /**
     * Show the form for creating a new resource.
     */
public function create()
{
    $partner = Auth::user()->partner;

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



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $partner = Auth::user()->partner;

        if (!$partner) {
            return redirect()->back()->with('error', 'Akun Anda belum terhubung dengan data Partner.');
        }

        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'customer_name' => 'required|string|max:255',
            'customer_type_id' => 'required|exists:customer_types,id',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'maps_address' => 'nullable|string',
        ]);

        Customer::create([
            'partner_id' => $partner->id,
            'sbu_koordinator_id' => $partner->sbu_koordinator_id,
            'customer_type_id' => $validated['customer_type_id'],
            'company_name' => $validated['company_name'],
            'customer_name' => $validated['customer_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'maps_address' => $validated['maps_address'] ?? null,
        ]);

        return redirect()
            ->route('mitra.customers.index')
            ->with('success', 'Customer berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Customer $customer)
    {
        // Pastikan partner hanya bisa melihat customer miliknya
        if ($customer->partner_id !== Auth::user()->partner->id) {
            abort(403);
        }

        return view('customers.show', compact('customer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
        $partner = Auth::user()->partner;

        if ($customer->partner_id !== $partner->id) {
            abort(403);
        }

        $categories = CustomerType::select('category')
            ->distinct()
            ->orderBy('category')
            ->get();

        // Ambil semua tipe untuk kategori customer ini
        $types = CustomerType::where('category', $customer->customerType->category)->get();

        return view('customers.edit', compact('customer', 'partner', 'categories', 'types'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Customer $customer)
    {
        $partner = Auth::user()->partner;

        if ($customer->partner_id !== $partner->id) {
            abort(403);
        }

        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'customer_name' => 'required|string|max:255',
            'customer_type_id' => 'required|exists:customer_types,id',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'maps_address' => 'nullable|string',
        ]);

        $customer->update([
            'customer_type_id' => $validated['customer_type_id'],
            'company_name' => $validated['company_name'],
            'customer_name' => $validated['customer_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'maps_address' => $validated['maps_address'] ?? null,
        ]);

        return redirect()
            ->route('mitra.customers.index')
            ->with('success', 'Customer berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        $partner = Auth::user()->partner;

        if ($customer->partner_id !== $partner->id) {
            abort(403);
        }

        $customer->delete();

        return redirect()
            ->route('mitra.customers.index')
            ->with('success', 'Customer berhasil dihapus.');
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
}
