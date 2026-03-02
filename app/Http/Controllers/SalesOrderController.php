<?php
// app/Http/Controllers/SalesOrderController.php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SalesOrderController extends Controller
{
    /**
     * Display a listing of the sales orders.
     */
    public function index(Request $request)
    {
        $query = SalesOrder::with(['creator', 'items'])
            ->latest();

        // Filter berdasarkan pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_so', 'like', "%{$search}%")
                    ->orWhere('pemesan', 'like', "%{$search}%")
                    ->orWhere('nama_proyek', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tanggal
        if ($request->filled('tanggal_awal')) {
            $query->whereDate('tanggal_so', '>=', $request->tanggal_awal);
        }
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal_so', '<=', $request->tanggal_akhir);
        }

        $salesOrders = $query->paginate(15);

        // Kirim data role ke view
        $userRole = Auth::user()->role;

        return view('sales-orders.index', compact('salesOrders', 'userRole'));
    }

    /**
     * Show the form for creating a new sales order.
     */
    public function create()
    {
        Log::info('Accessing create method', [
            'user' => Auth::user()->name,
            'role' => Auth::user()->role,
            'isPartner' => Auth::user()->isPartner(),
            'url' => request()->url()
        ]);

        // ✅ PERBAIKAN: Gunakan method isAdmin() dan isPartner() dari User model
        if (!Auth::user()->isAdmin() && !Auth::user()->isPartner()) {
            abort(403, 'Unauthorized action. Hanya Admin dan Partner yang dapat mengakses.');
        }

        // Ambil produk aktif saja
        $products = Product::with('category')
            // ->where('is_active', true)
            ->orderBy('nama_produk')
            ->get();

        // Generate nomor SO
        $nomor_so = $this->generateNomorSO();

        $userRole = Auth::user()->role;

        return view('sales-orders.create', compact('products', 'nomor_so', 'userRole'));
    }

    /**
     * Store a newly created sales order.
     */
    public function store(Request $request)
    {
        // Cek akses: hanya partner dan admin yang bisa store
        if (!Auth::user()->isAdmin() && !Auth::user()->isPartner()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'nomor_so' => 'required|unique:sales_orders',
            'tanggal_so' => 'required|date',
            'pemesan' => 'required|string|max:255',
            'npwp' => 'nullable|string|max:255',
            'nomor_proyek' => 'nullable|string|max:255',
            'nama_proyek' => 'nullable|string|max:255',
            'alamat_proyek' => 'nullable|string',
            'nomor_ref_pelanggan' => 'nullable|string|max:255',
            'nomor_kontrak' => 'nullable|string|max:255',
            'tanggal_kontrak' => 'nullable|date',
            'syarat_pembayaran' => 'nullable|string|max:255',
            'diskon' => 'nullable|numeric|min:0',
            'ppn_persen' => 'nullable|numeric|min:0|max:100',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|numeric|min:0.01',
            'items.*.harga' => 'required|numeric|min:0',
            'items.*.diskon_persen' => 'nullable|numeric|min:0|max:100',
        ]);

        DB::transaction(function () use ($request) {
            // Simpan header SO
            $salesOrder = SalesOrder::create([
                'nomor_so' => $request->nomor_so,
                'tanggal_so' => $request->tanggal_so,
                'nomor_ref_pelanggan' => $request->nomor_ref_pelanggan,
                'nomor_kontrak' => $request->nomor_kontrak,
                'tanggal_kontrak' => $request->tanggal_kontrak,
                'syarat_pembayaran' => $request->syarat_pembayaran,
                'pemesan' => $request->pemesan,
                'npwp' => $request->npwp,
                'nomor_proyek' => $request->nomor_proyek,
                'nama_proyek' => $request->nama_proyek,
                'alamat_proyek' => $request->alamat_proyek,
                'diskon' => $request->diskon ?? 0,
                'ppn_persen' => $request->ppn_persen ?? 11,
                'status' => 'draft',
            ]);

            // Simpan items
            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);

                SalesOrderItem::create([
                    'sales_order_id' => $salesOrder->id,
                    'product_id' => $item['product_id'],
                    'kode_produk' => $product->kode_produk,
                    'nama_produk' => $product->nama_produk,
                    'kategori' => $product->category->name ?? null,
                    'unit' => $item['unit'] ?? $product->unit ?? 'PCS',
                    'qty' => $item['qty'],
                    'harga' => $item['harga'],
                    'diskon_persen' => $item['diskon_persen'] ?? 0,
                ]);
            }

            // Hitung ulang total
            $salesOrder->recalculateTotal();
        });

        return redirect()->route($this->getRoutePrefix() . '.sales-orders.index')
            ->with('success', 'Sales Order berhasil dibuat.');
    }

    /**
     * Display the specified sales order.
     */
    public function show($id)
    {
        $salesOrder = SalesOrder::with(['items.product', 'creator', 'updater'])
            ->findOrFail($id);

        $userRole = Auth::user()->role;

        return view('sales-orders.show', compact('salesOrder', 'userRole'));
    }

    /**
     * Show the form for editing the specified sales order.
     */
    public function edit($id)
    {
        // Cek akses: hanya partner dan admin yang bisa edit
        if (!Auth::user()->isAdmin() && !Auth::user()->isPartner()) {
            abort(403, 'Unauthorized action.');
        }

        $salesOrder = SalesOrder::with('items')->findOrFail($id);

        if ($salesOrder->status === 'terkirim') {
            return redirect()->route($this->getRoutePrefix() . '.sales-orders.show', $id)
                ->with('error', 'Sales Order sudah terkirim dan tidak dapat diedit.');
        }

        // Ambil produk aktif saja
        $products = Product::with('category')
            // ->where('is_active', true)
            ->orderBy('nama_produk')
            ->get();

        $userRole = Auth::user()->role;

        return view('sales-orders.edit', compact('salesOrder', 'products', 'userRole'));
    }

    /**
     * Update the specified sales order.
     */
    public function update(Request $request, $id)
    {
        // Cek akses: hanya partner dan admin yang bisa update
        if (!Auth::user()->isAdmin() && !Auth::user()->isPartner()) {
            abort(403, 'Unauthorized action.');
        }

        $salesOrder = SalesOrder::findOrFail($id);

        if ($salesOrder->status === 'terkirim') {
            return redirect()->route($this->getRoutePrefix() . '.sales-orders.show', $id)
                ->with('error', 'Sales Order sudah terkirim dan tidak dapat diupdate.');
        }

        $request->validate([
            'tanggal_so' => 'required|date',
            'pemesan' => 'required|string|max:255',
            'npwp' => 'nullable|string|max:255',
            'nomor_proyek' => 'nullable|string|max:255',
            'nama_proyek' => 'nullable|string|max:255',
            'alamat_proyek' => 'nullable|string',
            'nomor_ref_pelanggan' => 'nullable|string|max:255',
            'nomor_kontrak' => 'nullable|string|max:255',
            'tanggal_kontrak' => 'nullable|date',
            'syarat_pembayaran' => 'nullable|string|max:255',
            'diskon' => 'nullable|numeric|min:0',
            'ppn_persen' => 'nullable|numeric|min:0|max:100',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|numeric|min:0.01',
            'items.*.harga' => 'required|numeric|min:0',
            'items.*.diskon_persen' => 'nullable|numeric|min:0|max:100',
        ]);

        DB::transaction(function () use ($request, $salesOrder) {
            // Update header SO
            $salesOrder->update([
                'tanggal_so' => $request->tanggal_so,
                'nomor_ref_pelanggan' => $request->nomor_ref_pelanggan,
                'nomor_kontrak' => $request->nomor_kontrak,
                'tanggal_kontrak' => $request->tanggal_kontrak,
                'syarat_pembayaran' => $request->syarat_pembayaran,
                'pemesan' => $request->pemesan,
                'npwp' => $request->npwp,
                'nomor_proyek' => $request->nomor_proyek,
                'nama_proyek' => $request->nama_proyek,
                'alamat_proyek' => $request->alamat_proyek,
                'diskon' => $request->diskon ?? 0,
                'ppn_persen' => $request->ppn_persen ?? 11,
            ]);

            // Hapus items lama
            $salesOrder->items()->delete();

            // Simpan items baru
            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);

                SalesOrderItem::create([
                    'sales_order_id' => $salesOrder->id,
                    'product_id' => $item['product_id'],
                    'kode_produk' => $product->kode_produk,
                    'nama_produk' => $product->nama_produk,
                    'kategori' => $product->category->name ?? null,
                    'unit' => $item['unit'] ?? $product->unit ?? 'PCS',
                    'qty' => $item['qty'],
                    'harga' => $item['harga'],
                    'diskon_persen' => $item['diskon_persen'] ?? 0,
                ]);
            }

            // Hitung ulang total
            $salesOrder->recalculateTotal();
        });

        return redirect()->route($this->getRoutePrefix() . '.sales-orders.show', $id)
            ->with('success', 'Sales Order berhasil diupdate.');
    }

    /**
     * Remove the specified sales order.
     */
    public function destroy($id)
    {
        // Cek akses: hanya partner dan admin yang bisa delete
        if (!Auth::user()->isAdmin() && !Auth::user()->isPartner()) {
            abort(403, 'Unauthorized action.');
        }

        $salesOrder = SalesOrder::findOrFail($id);

        if ($salesOrder->status === 'terkirim') {
            return redirect()->route($this->getRoutePrefix() . '.sales-orders.index')
                ->with('error', 'Sales Order sudah terkirim dan tidak dapat dihapus.');
        }

        DB::transaction(function () use ($salesOrder) {
            $salesOrder->items()->delete();
            $salesOrder->delete();
        });

        return redirect()->route($this->getRoutePrefix() . '.sales-orders.index')
            ->with('success', 'Sales Order berhasil dihapus.');
    }

    /**
     * Print the specified sales order.
     */
    public function print($id)
    {
        $salesOrder = SalesOrder::with(['items.product', 'creator'])
            ->findOrFail($id);

        $userRole = Auth::user()->role;

        return view('sales-orders.print', compact('salesOrder', 'userRole'));
    }

    /**
     * Update status sales order.
     */
    public function updateStatus(Request $request, $id)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->isPartner()) {
            abort(403, 'Unauthorized action.');
        }

        $salesOrder = SalesOrder::findOrFail($id);

        $request->validate([
            'status' => 'required|in:draft,proses,terkirim',
        ]);

        $salesOrder->status = $request->status;
        $salesOrder->save();

        return redirect()->route($this->getRoutePrefix() . '.sales-orders.show', $id)
            ->with('success', 'Status berhasil diupdate.');
    }

    /**
     * Generate nomor SO
     */
    private function generateNomorSO()
    {
        $user = Auth::user();

        $prefix = 'SO/ATL';
        $kodeWilayah = '00.00';

        try {
            // Jika user adalah Partner, ambil kode wilayah dari partnernya
            if ($user->isPartner()) {
                $partner = $user->partner;

                if ($partner && !empty($partner->kabupaten_id)) {
                    // Pastikan formatnya xx.xx
                    $kabupatenId = $partner->kabupaten_id;

                    // Hapus strip jika ada (misal "36.72-001" -> "36.72")
                    if (strpos($kabupatenId, '-') !== false) {
                        $kabupatenId = explode('-', $kabupatenId)[0];
                    }

                    $kodeWilayah = $kabupatenId;

                    Log::info('Generate SO for partner', [
                        'partner_id' => $partner->id,
                        'original_kabupaten_id' => $partner->kabupaten_id,
                        'processed_kabupaten_id' => $kabupatenId,
                        'kode_wilayah' => $kodeWilayah
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::error('Error getting partner wilayah', [
                'error' => $e->getMessage()
            ]);
            $kodeWilayah = '00.00';
        }

        // Cari nomor urut terakhir untuk kode wilayah ini
        $lastSO = SalesOrder::where('nomor_so', 'like', $prefix . '/' . $kodeWilayah . '/%')
            ->orderBy('id', 'desc')
            ->first();

        if ($lastSO) {
            $lastNumber = intval(substr($lastSO->nomor_so, -5));
            $newNumber = str_pad($lastNumber + 1, 5, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '00001';
        }

        $nomorSO = $prefix . '/' . $kodeWilayah . '/' . $newNumber;

        Log::info('Generated SO number', ['nomor_so' => $nomorSO]);

        return $nomorSO;
    }

    /**
     * Get route prefix based on user role
     */
    private function getRoutePrefix()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return 'admin';
        } elseif ($user->isSbu()) {
            return 'sbu';
        } elseif ($user->isPartner()) {
            return 'partnership';
        }

        abort(403, 'Unauthorized access.');
    }
}
