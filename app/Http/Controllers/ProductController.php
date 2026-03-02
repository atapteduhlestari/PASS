<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use App\Models\Unit;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function index()
    {
        $products = Product::with(['category', 'unitData'])
            ->latest()
            ->paginate(10);

        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        $units = Unit::all();

        $accessories = Product::where('tipe_produk', 'aksesoris')->get();
        $services = Product::where('tipe_produk', 'services')->get();

        return view('products.create', compact(
            'categories',
            'units',
            'accessories',
            'services'
        ));
    }


    public function store(Request $request)
    {
        // validasi request dulu
        $validated = $request->validate([
            'kode_produk'            => 'required|string|max:50|unique:products,kode_produk',
            'kategori_id'               => 'required|exists:categories,id',
            'tipe_produk'            => 'required|in:main,aksesoris,services',
            'nama_produk'            => 'required|string|max:255',
            'input_satuan'           => 'required|numeric|min:1',
            'unit_id'                => 'nullable|exists:mst_unit,unit_id',
            'harga_price_list'       => 'nullable|numeric|min:0',
            'harga_pokok_pembelian' => 'nullable|numeric|min:0|lte:harga_price_list',
            'spesifikasi_produk'     => 'nullable|string',
            'deskripsi_produk'       => 'nullable|string',
            'photo_produk'           => 'nullable|image|max:5120',
            'photos'                 => 'nullable|array|max:4',
            'photos.*'               => 'image|max:5120',
        ]);


        // fallback untuk kolom NOT NULL
        $validated['unit_id'] = $validated['unit_id'] ?? ($validated['tipe_produk'] === 'main' ? 1 : null);
        $validated['harga_hpp']  = $validated['harga_pokok_pembelian'] ?? 0;
        $validated['harga_jual'] = $validated['harga_price_list'] ?? 0;

        // simpan foto
        if ($request->hasFile('photo_produk')) {
            $validated['photo_produk'] = $request->file('photo_produk')->store('products', 'public');
        }

        // simpan ke database
        $product = Product::create($validated);
        // SIMPAN FOTO DETAIL (jika ada)
        if ($request->hasFile('photos')) {

            foreach ($request->file('photos') as $file) {

                if ($file) { // penting supaya tidak error jika ada slot kosong
                    $path = $file->store('product_details', 'public');

                    $product->photos()->create([
                        'photo_path' => $path,
                        'is_primary' => false,
                    ]);
                }
            }
        }


        // simpan accessories jika tipe main
        if ($product->tipe_produk === 'main') {

            $allIds = [];

            if ($request->filled('accessories')) {
                $allIds = array_merge(
                    $allIds,
                    collect($request->accessories)
                        ->pluck('accessory_id')
                        ->filter()   // 🔥 PENTING: buang null
                        ->toArray()
                );
            }

            if ($request->filled('services')) {
                $allIds = array_merge(
                    $allIds,
                    collect($request->services)
                        ->pluck('accessory_id')
                        ->filter()   // 🔥 PENTING
                        ->toArray()
                );
            }

            if (!empty($allIds)) {
                $product->accessories()->syncWithoutDetaching($allIds);
            }
        }



        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan');
    }


    public function edit(Product $product)
    {
        $categories = Category::all();
        $units = Unit::all();

        $accessories = Product::where('tipe_produk', 'aksesoris')->get();
        $services = Product::where('tipe_produk', 'services')->get();

        // 🔥 AMBIL ID AKSESORIS & SERVICES YANG SUDAH TERPILIH
        $selectedAccessoryIds = $product->accessories->pluck('id')->toArray();

        return view('products.edit', compact(
            'product',
            'categories',
            'units',
            'accessories',
            'services',
            'selectedAccessoryIds'
        ));
    }



    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'kode_produk'            => 'required|string|max:50|unique:products,kode_produk,' . $product->id,
            'kategori_id'               => 'required|exists:categories,id',
            'tipe_produk'            => 'required|in:main,aksesoris,services',
            'nama_produk'            => 'required|string|max:255',
            'input_satuan'           => 'required|numeric|min:1',
            'unit_id'                => 'nullable|exists:mst_unit,unit_id',
            'harga_price_list'       => 'nullable|numeric|min:0',
            'harga_pokok_pembelian' => 'nullable|numeric|min:0|lte:harga_price_list',
            'spesifikasi_produk'     => 'nullable|string',
            'deskripsi_produk'       => 'nullable|string',
            'photo_produk'           => 'nullable|image|max:5120',
            'photos'                 => 'nullable|array|max:4',
            'photos.*'               => 'image|max:5120',
        ]);


        // fallback value untuk kolom NOT NULL
        $validated['unit_id'] = $validated['unit_id'] ?? ($validated['tipe_produk'] === 'main' ? 1 : null);
        $validated['harga_hpp']  = $validated['harga_pokok_pembelian'] ?? 0;
        $validated['harga_jual'] = $validated['harga_price_list'] ?? 0;

        if ($request->hasFile('photo_produk')) {
            $validated['photo_produk'] = $request->file('photo_produk')->store('products', 'public');
        }

        $product->update($validated);
        if ($request->hasFile('photos')) {

            foreach ($request->file('photos') as $file) {
                if ($file) {
                    $path = $file->store('product_details', 'public');

                    $product->photos()->create([
                        'photo_path' => $path,
                        'is_primary' => false,
                    ]);
                }
            }
        }

        // update accessories
        if ($product->tipe_produk === 'main') {

            $allIds = [];

            if ($request->filled('accessories')) {
                $allIds = array_merge(
                    $allIds,
                    collect($request->accessories)
                        ->pluck('accessory_id')
                        ->filter()
                        ->toArray()
                );
            }

            if ($request->filled('services')) {
                $allIds = array_merge(
                    $allIds,
                    collect($request->services)
                        ->pluck('accessory_id')
                        ->filter()
                        ->toArray()
                );
            }

            $product->accessories()->sync($allIds);
        } else {
            $product->accessories()->detach();
        }




        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui');
    }

    public function show(Product $product)
    {
        $product->load([
            'category',
            'unitData',
            'photos',
            'accessories'
        ]);

        // Pisahkan accessories & services
        $accessories = $product->accessories->where('tipe_produk', 'aksesoris');
        $services = $product->accessories->where('tipe_produk', 'services');

        return view('products.show', compact(
            'product',
            'accessories',
            'services'
        ));
    }

    public function destroy(Product $product)
    {
        // 1️⃣ Hapus relasi pivot (accessories & services)
        $product->accessories()->detach();

        // 2️⃣ Hapus foto detail dari storage + database
        foreach ($product->photos as $photo) {
            if ($photo->photo_path && Storage::disk('public')->exists($photo->photo_path)) {
                Storage::disk('public')->delete($photo->photo_path);
            }
            $photo->delete();
        }

        // 3️⃣ Hapus foto utama dari storage
        if ($product->photo_produk && Storage::disk('public')->exists($product->photo_produk)) {
            Storage::disk('public')->delete($product->photo_produk);
        }

        // 4️⃣ Hapus produk
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus');
    }
}
