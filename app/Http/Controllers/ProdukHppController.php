<?php

namespace App\Http\Controllers;

use App\Models\ParameterProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // <-- TAMBAHKAN INI
use App\Models\MstParamater;
use App\Models\Product;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\JsonResponse;

class ProdukHppController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $paramaters = ParameterProduk::orderBy('created_at', 'desc')->paginate(10);
        return view('mst_parameter.index', compact('paramaters'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mst_parameter.create', [
            'paramater' => new ParameterProduk(),
            'title' => 'Tambah Parameter',
            'submitRoute' => 'admin.mst_parameter.store'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $request->validate([
        'jenis_produk' => 'required|in:main,aksesoris,jasa|unique:mst_paramater,jenis_produk',
        'hpp_paramater' => 'required|numeric|min:0|max:100', // PERBAIKAN: ganti dari par_hpp_prod_main
    ], [
        'jenis_produk.required' => 'Jenis produk wajib dipilih',
        'jenis_produk.in' => 'Jenis produk tidak valid',
        'jenis_produk.unique' => 'Parameter untuk jenis produk ini sudah ada',
        'hpp_paramater.required' => 'Nilai HPP wajib diisi',
        'hpp_paramater.numeric' => 'Nilai HPP harus berupa angka',
        'hpp_paramater.min' => 'Nilai HPP minimal 0%',
        'hpp_paramater.max' => 'Nilai HPP maksimal 100%',
    ]);

    try {
        DB::beginTransaction();

        ParameterProduk::create([
            'jenis_produk' => $request->jenis_produk,
            'hpp_parameter' => $request->hpp_paramater, // PERBAIKAN
            'created_by' => Auth::user()->name ?? Auth::user()->email,
        ]);

        DB::commit();

        return redirect()
            ->route('admin.mst_parameter.index')
            ->with('success', 'Parameter HPP berhasil ditambahkan');

    } catch (\Exception $e) {
        DB::rollBack();
        
        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}
    /**
     * Display the specified resource.
     */
    // public function show($id)
    // {
    //     return view('mst_paramater.show', compact('mstParamater'));
    // }

    /**
     * Show the form for editing the specified resource.
     */
 public function edit($id)
    {
        $paramater = ParameterProduk::findOrFail($id);
        
        return view('mst_parameter.edit', [
            'paramater' => $paramater,
            'title' => 'Edit Parameter HPP', // <-- PASTIKAN INI ADA
            'submitRoute' => 'admin.mst_parameter.update'
        ]);
    }
    /**
     * Update the specified resource in storage.
     */
  public function update(Request $request, $id)
{
    $request->validate([
        'jenis_produk' => 'required|in:main,aksesoris,jasa|unique:mst_paramater,jenis_produk,' . $id,
        'hpp_paramater' => 'required|numeric|min:0|max:100',
    ], [
        'jenis_produk.required' => 'Jenis produk wajib dipilih',
        'jenis_produk.in' => 'Jenis produk tidak valid',
        'jenis_produk.unique' => 'Parameter untuk jenis produk ini sudah ada',
        'hpp_paramater.required' => 'Nilai HPP wajib diisi',
        'hpp_paramater.numeric' => 'Nilai HPP harus berupa angka',
        'hpp_paramater.min' => 'Nilai HPP minimal 0%',
        'hpp_paramater.max' => 'Nilai HPP maksimal 100%',
    ]);

    try {
        DB::beginTransaction();

        // Cari data berdasarkan ID
        $paramater = ParameterProduk::findOrFail($id); // atau MstParamater::findOrFail($id)
        
        // Update data
        $paramater->update([
            'jenis_produk' => $request->jenis_produk,
            'hpp_parameter' => $request->hpp_paramater,
            'updated_by' => Auth::user()->name ?? Auth::user()->email,
        ]);

        DB::commit();

        return redirect()
            ->route('admin.mst_parameter.index')
            ->with('success', 'Parameter HPP berhasil diperbarui');

    } catch (\Exception $e) {
        DB::rollBack();
        
        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}

    /**
     * Remove the specified resource from storage.
     */
    // public function destroy($id)
    // {
    //     try {
    //         $mstParamater->delete();

    //         return redirect()
    //             ->route('mst-paramater.index')
    //             ->with('success', 'Parameter berhasil dihapus');

    //     } catch (\Exception $e) {
    //         return redirect()
    //             ->back()
    //             ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    //     }
    // }

public function updateHargaProduk(Request $request): JsonResponse
{
    try {
        // Log request masuk
        Log::info('Update Harga Produk - Request received', [
            'parameter_id' => $request->parameter_id,
            'jenis_produk' => $request->jenis_produk,
            'hpp_baru' => $request->hpp_baru,
            'user' => Auth::user()->name ?? Auth::user()->email,
            'ip' => $request->ip()
        ]);

        $request->validate([
            'parameter_id' => 'required|exists:mst_paramater,id',
            'jenis_produk' => 'required|in:main,aksesoris,jasa',
            'hpp_baru' => 'required|numeric|min:0|max:100'
        ]);

        DB::beginTransaction();
        Log::info('Transaction started');

        // Ambil parameter
        $parameter = ParameterProduk::findOrFail($request->parameter_id);
        Log::info('Parameter found', [
            'parameter_id' => $parameter->id,
            'old_hpp' => $parameter->hpp_parameter
        ]);

        // Update parameter
        $parameter->update([
            'hpp_parameter' => $request->hpp_baru,
            'updated_by' => Auth::user()->name ?? Auth::user()->email,
        ]);
        Log::info('Parameter updated', [
            'new_hpp' => $request->hpp_baru
        ]);

        // Cari semua produk dengan jenis yang sama
        $products = Product::where('tipe_produk', $request->jenis_produk)->get();
        Log::info('Products found', [
            'jenis_produk' => $request->jenis_produk,
            'count' => $products->count()
        ]);

        $updatedCount = 0;
        foreach ($products as $product) {
            Log::debug('Processing product', [
                'product_id' => $product->id,
                'product_name' => $product->nama_produk,
                'current_harga_pokok' => $product->harga_pokok_pembelian,
                'harga_price_list' => $product->harga_price_list
            ]);

            if ($product->harga_price_list > 0) {
                // Hitung ulang HPP
                $hppBaru = $product->harga_price_list * ((100 - $request->hpp_baru) / 100);
                
                Log::debug('Calculated new HPP', [
                    'product_id' => $product->id,
                    'hpp_baru' => $hppBaru,
                    'calculation' => $product->harga_price_list * ((100 - $request->hpp_baru) / 100),                ]);

                try {
                    // Update produk
                    $product->update([
                        'harga_pokok_pembelian' => $hppBaru,
                        'parameter_produk_id' => $parameter->id
                    ]);
                    
                    Log::info('Product updated successfully', [
                        'product_id' => $product->id,
                        'new_harga_pokok' => $hppBaru,
                        'parameter_produk_id' => $parameter->id
                    ]);
                    
                    $updatedCount++;
                } catch (\Exception $e) {
                    Log::error('Failed to update product', [
                        'product_id' => $product->id,
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);
                    throw $e;
                }
            } else {
                Log::warning('Product skipped - harga_price_list is 0', [
                    'product_id' => $product->id,
                    'harga_price_list' => $product->harga_price_list
                ]);
            }
        }

        DB::commit();
        Log::info('Transaction committed', [
            'updated_count' => $updatedCount,
            'total_products' => $products->count()
        ]);

        return response()->json([
            'success' => true,
            'message' => "Berhasil memperbarui {$updatedCount} produk dengan jenis {$request->jenis_produk}",
            'updated_count' => $updatedCount,
            'total_products' => $products->count()
        ]);
        
    } catch (\Illuminate\Validation\ValidationException $e) {
        DB::rollBack();
        Log::warning('Validation error', [
            'errors' => $e->errors(),
            'request_data' => $request->all()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Validasi gagal: ' . implode(', ', array_map('implode', $e->errors()))
        ], 422);
        
    } catch (\Exception $e) {
        DB::rollBack();
        
        Log::error('Update Harga Produk - Error occurred', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'request' => $request->all(),
            'user' => Auth::user()->name ?? Auth::user()->email
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            'error_detail' => config('app.debug') ? $e->getMessage() : null
        ], 500);
    }
}
}