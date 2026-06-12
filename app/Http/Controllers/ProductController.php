<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ParameterProduk;
use App\Models\Product;
use App\Models\ProductPhotoDetail; // ← Tambahkan ini
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\JsonResponse;
class ProductController extends Controller
{

public function index(Request $request)
{
    $query = Product::with(['categories', 'unitData']); // Ubah 'category' menjadi 'categories'

    // Filter pencarian
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('nama_produk', 'iLIKE', "%{$search}%")
              ->orWhere('kode_produk', 'iLIKE', "%{$search}%");
        });
    }

    // Filter tipe
    if ($request->filled('tipe')) {
        $query->where('tipe_produk', $request->tipe);
    }

    // Filter kategori (multiple categories)
    if ($request->filled('kategori')) {
        $query->whereHas('categories', function($q) use ($request) {
            $q->where('category_id', $request->kategori);
        });
    }

    // AMBIL NILAI PER_PAGE dari request (default 10)
    $perPage = $request->input('per_page', 10);
    
    // Validasi per_page hanya boleh 10, 25, 50, 100
    $allowedPerPage = [10, 25, 50, 100];
    if (!in_array($perPage, $allowedPerPage)) {
        $perPage = 10;
    }

    // PENTING: Simpan filter ke session atau gunakan query string
    $products = $query->latest()->paginate($perPage);
    
    // Tambahkan query string ke pagination links (termasuk per_page)
    $products->appends($request->only(['search', 'tipe', 'kategori', 'per_page']));

    // Jika request AJAX
    if ($request->ajax()) {
        $html = $this->renderTableRows($products);
        $pagination = $products->links()->render();
        
        return response()->json([
            'html' => $html,
            'pagination' => $pagination
        ]);
    }

    // Data untuk filter
    $categories = Category::orderBy('category_name')->get();
    $tipeOptions = Product::select('tipe_produk')->distinct()->whereNotNull('tipe_produk')->get();

    return view('products.index', compact('products', 'categories', 'tipeOptions'));
}

private function renderTableRows($products)
{
    $html = '';
    foreach ($products as $index => $product) {
        $html .= '
        <tr class="hover:bg-gray-50 transition">
            <td class="px-4 py-3 text-gray-600">' . ($products->firstItem() + $index) . '</td>
            <td class="px-4 py-3">';
        
        if ($product->photo_produk) {
            $html .= '<img src="' . asset('storage/'.$product->photo_produk) . '" class="w-12 h-12 object-cover rounded border">';
        } else {
            $html .= '<div class="w-12 h-12 bg-gray-100 rounded border flex items-center justify-center">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>';
        }
        
        $tipeClass = $product->tipe_produk == 'main' ? 'bg-blue-100 text-blue-700' : 
                    ($product->tipe_produk == 'aksesoris' ? 'bg-green-100 text-green-700' : 'bg-purple-100 text-purple-700');
        
        // Tampilkan multiple categories
        $categoriesHtml = '';
        foreach ($product->categories as $cat) {
            $categoriesHtml .= '<span class="inline-block px-1.5 py-0.5 text-xs rounded-full bg-indigo-50 text-indigo-700 mr-1 mb-1">' . e($cat->category_name) . '</span>';
        }
        if (empty($categoriesHtml)) {
            $categoriesHtml = '<span class="text-gray-400 text-xs">-</span>';
        }
        
        $html .= '</td>
            <td class="px-4 py-3 font-mono text-xs text-gray-600">' . e($product->kode_produk) . '</td>
            <td class="px-4 py-3 font-medium text-gray-800">' . e($product->nama_produk) . '</td>
            <td class="px-4 py-3">
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium ' . $tipeClass . '">
                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                    ' . ucfirst($product->tipe_produk) . '
                </span>
            </td>
            <td class="px-4 py-3">
                <div class="flex flex-wrap gap-1">
                    ' . $categoriesHtml . '
                </div>
            </td>
            <td class="px-4 py-3 text-gray-600">' . e($product->unitData->unit_name ?? '-') . '</td>
            <td class="px-4 py-3 text-right font-medium text-gray-800">' . number_format($product->harga_price_list, 0, ',', '.') . '</td>
            <td class="px-4 py-3 text-center">
                <div class="flex items-center justify-center gap-2">
                    <a href="' . route('products.show', $product->slug) . '" class="inline-flex items-center gap-1 px-2 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs rounded transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        Detail
                    </a>';
        
        if (auth()->user()->hasRole('admin_pusat')) {
            $html .= '
                    <a href="' . route('admin.products.edit', $product->slug) . '" class="inline-flex items-center gap-1 px-2 py-1 bg-yellow-50 hover:bg-yellow-100 text-yellow-700 text-xs rounded transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit
                    </a>
                    <form action="' . route('admin.products.destroy', $product->slug) . '" method="POST" class="inline" onsubmit="return confirm(\'Yakin hapus produk ' . e($product->nama_produk) . '?\')">
                        ' . csrf_field() . '
                        ' . method_field('DELETE') . '
                        <button type="submit" class="inline-flex items-center gap-1 px-2 py-1 bg-red-50 hover:bg-red-100 text-red-700 text-xs rounded transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Hapus
                        </button>
                    </form>';
        }
        
        $html .= '</div>
            </td>
        </tr>';
    }
    
    if ($products->isEmpty()) {
        $html = '<tr><td colspan="9" class="px-4 py-8 text-center text-gray-500">
                    <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <p>Belum ada data produk</p>';
        if (auth()->user()->hasRole('admin_pusat')) {
            $html .= '<a href="' . route('admin.products.create') . '" class="inline-block mt-2 text-sm text-blue-600 hover:text-blue-800">+ Tambah produk pertama</a>';
        }
        $html .= '</td></tr>';
    }
    
    return $html;
}
    public function create()
{
    $categories = Category::all();
    $units = Unit::all();
    $parameterProduk = ParameterProduk::all();
    
    // Ambil accessories dengan unit_name
    $accessories = Product::with('unitData')->get()
        ->map(function($item) {
            return [
                'id' => $item->id,
                'kode_produk' => $item->kode_produk,
                'nama_produk' => $item->nama_produk,
                'harga_price_list' => $item->harga_price_list,
                'harga_pokok_pembelian' => $item->harga_pokok_pembelian,
                'unit_name' => $item->unitData->unit_name ?? '-',
                'unit_id' => $item->unit_id
            ];
        });
    
    // Ambil services dengan unit_name
    $services = Product::with('unitData')
        ->where('tipe_produk', 'services')
        ->get()
        ->map(function($item) {
            return [
                'id' => $item->id,
                'kode_produk' => $item->kode_produk,
                'nama_produk' => $item->nama_produk,
                'harga_price_list' => $item->harga_price_list,
                'harga_pokok_pembelian' => $item->harga_pokok_pembelian,
                'unit_name' => $item->unitData->unit_name ?? '-',
                'unit_id' => $item->unit_id
            ];
        });
$allAccessories = Product::with('unitData')
        ->orderBy('kode_produk')
        ->get();
    
    return view('products.create', compact(
        'categories',
        'units',
        'parameterProduk',
        'accessories',
        'services',
          'allAccessories'
    ));
}


   public function store(Request $request)
{
    // AMBIL DATA ASLI DAN CONVERT HARGA
    $hargaPriceList = $request->input('harga_price_list');
    $hargaPokokPembelian = $request->input('harga_pokok_pembelian');
    
    // FORCE CONVERT: hapus titik, lalu jadi integer
    $hargaPriceList = (int) str_replace('.', '', $hargaPriceList);
    $hargaPokokPembelian = (int) str_replace('.', '', $hargaPokokPembelian);
    
    // validasi request
    $validated = $request->validate([
        'kode_produk'            => 'required|string|max:50|unique:products,kode_produk',
        'category_ids'           => 'required|array|min:1', // minimal 1 kategori
        'category_ids.*'         => 'exists:categories,id',
        'tipe_produk'            => 'required|in:main,aksesoris,services',
        'parameter_produk_id'    => 'nullable|exists:mst_paramater,id',
        'nama_produk'            => 'required|string|max:255',
        'unit_id'                => 'nullable|exists:mst_unit,unit_id',
        'harga_price_list'       => 'nullable|numeric|min:0',
        'harga_pokok_pembelian'  => 'nullable|numeric|min:0|lte:harga_price_list',
        'spesifikasi_produk'     => 'nullable|string',
        'deskripsi_produk'       => 'nullable|string',
        'photo_produk'           => 'nullable|image|max:5120',
        'photos'                 => 'nullable|array|max:4',
        'photos.*'               => 'image|max:5120',
    ]);
    
    // Ambil kategori pertama sebagai kategori_id (untuk kolom lama)
$firstCategoryId = $validated['category_ids'][0] ?? null;

    // Siapkan data untuk create
    $data = [
        'kode_produk' => $validated['kode_produk'],
        'tipe_produk' => $validated['tipe_produk'],
        'nama_produk' => $validated['nama_produk'],
        'kategori_id' => $firstCategoryId,
        'unit_id' => $validated['unit_id'] ?? ($validated['tipe_produk'] === 'main' ? 1 : null),
        'harga_price_list' => $hargaPriceList,
        'harga_pokok_pembelian' => $hargaPokokPembelian,
        'harga_hpp' => $hargaPokokPembelian ?? 0,
        'harga_jual' => $hargaPriceList ?? 0,
        'spesifikasi_produk' => $validated['spesifikasi_produk'] ?? null,
        'deskripsi_produk' => $validated['deskripsi_produk'] ?? null,
        'parameter_produk_id' => $validated['parameter_produk_id'] ?? null,
    ];
    
    // Set parameter_produk_id berdasarkan tipe_produk jika tidak diisi
    if (empty($data['parameter_produk_id']) && $request->filled('tipe_produk')) {
        $parameter = ParameterProduk::where('jenis_produk', $request->tipe_produk)->first();
        if ($parameter) {
            $data['parameter_produk_id'] = $parameter->id;
        }
    }
    
    // simpan foto utama
    if ($request->hasFile('photo_produk')) {
        $data['photo_produk'] = $request->file('photo_produk')->store('products', 'public');
    }
    
    // simpan ke database
    $product = Product::create($data);
    
    // SYNC CATEGORIES (many-to-many)
    if ($request->has('category_ids')) {
        $product->categories()->sync($request->category_ids);
    }
    
    // SIMPAN FOTO DETAIL (jika ada)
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
    
    // simpan accessories jika tipe main
    if ($product->tipe_produk === 'main') {
        $allIds = [];
        
        if ($request->filled('accessories')) {
            $accessoryIds = collect($request->accessories)
                ->pluck('accessory_id')
                ->filter()
                ->unique()
                ->values()
                ->toArray();
            $allIds = array_merge($allIds, $accessoryIds);
        }
        
        if ($request->filled('services')) {
            $serviceIds = collect($request->services)
                ->pluck('accessory_id')
                ->filter()
                ->unique()
                ->values()
                ->toArray();
            $allIds = array_merge($allIds, $serviceIds);
        }
        
        $allIds = array_unique($allIds);
        
        if (!empty($allIds)) {
            $product->accessories()->syncWithoutDetaching($allIds);
        }
    }
    
    return redirect()->route('admin.products.show', $product->slug)
        ->with('success', 'Produk berhasil ditambahkan');
}

    public function edit(Product $product)
    {
        $categories = Category::all();
        $units = Unit::all();
        $parameterProduk = ParameterProduk::all();
        $accessories = Product::where('tipe_produk', 'aksesoris')->get();
        $services = Product::where('tipe_produk', 'services')->get();


        $selectedAccessoryIds = $product->accessories->pluck('id')->toArray();

          $allAccessories = Product::with('unitData')
        ->orderBy('kode_produk')
        ->get();

        return view('products.edit', compact(
            'product',
            'categories',
            'units',
            'parameterProduk',
            'accessories',
            'services',
           'allAccessories',
            'selectedAccessoryIds'
        ));
    }



  public function update(Request $request, Product $product)
{
    // AMBIL DATA ASLI
    $hargaPriceList = $request->input('harga_price_list');
    $hargaPokokPembelian = $request->input('harga_pokok_pembelian');
    
    // FORCE CONVERT: hapus titik, lalu jadi integer
    $hargaPriceList = (int) str_replace('.', '', $hargaPriceList);
    $hargaPokokPembelian = (int) str_replace('.', '', $hargaPokokPembelian);
    
    // MASUKKAN KEMBALI KE REQUEST
    $request->merge([
        'harga_price_list' => $hargaPriceList,
        'harga_pokok_pembelian' => $hargaPokokPembelian
    ]);
    
    // VALIDASI (dengan multiple categories)
    $validated = $request->validate([
        'kode_produk'            => 'required|string|max:50|unique:products,kode_produk,' . $product->id,
        'category_ids'           => 'required|array|min:1', // multiple categories
        'category_ids.*'         => 'exists:categories,id',
        'tipe_produk'            => 'required|in:main,aksesoris,services',
        'parameter_produk_id'    => 'nullable|exists:mst_paramater,id',
        'nama_produk'            => 'required|string|max:255',
        'unit_id'                => 'nullable|exists:mst_unit,unit_id',
        'harga_price_list'       => 'nullable|numeric|min:0',
        'harga_pokok_pembelian'  => 'nullable|numeric|min:0|lte:harga_price_list',
        'spesifikasi_produk'     => 'nullable|string',
        'deskripsi_produk'       => 'nullable|string',
        'photo_produk'           => 'nullable|image|max:5120',
        'photos'                 => 'nullable|array|max:4',
        'photos.*'               => 'image|max:5120',
    ]);

    // ✅ Ambil kategori pertama untuk kolom kategori_id (backward compatibility)
    $firstCategoryId = $validated['category_ids'][0] ?? $product->kategori_id;
    
    // ✅ Siapkan data untuk update (termasuk kategori_id)
    $updateData = [
        'kode_produk' => $validated['kode_produk'],
        'tipe_produk' => $validated['tipe_produk'],
        'nama_produk' => $validated['nama_produk'],
        'kategori_id' => $firstCategoryId, // ✅ TAMBAHKAN INI
        'unit_id' => $validated['unit_id'] ?? ($validated['tipe_produk'] === 'main' ? 1 : null),
        'harga_price_list' => $validated['harga_price_list'] ?? 0,
        'harga_pokok_pembelian' => $validated['harga_pokok_pembelian'] ?? 0,
        'harga_hpp' => $validated['harga_pokok_pembelian'] ?? 0,
        'harga_jual' => $validated['harga_price_list'] ?? 0,
        'spesifikasi_produk' => $validated['spesifikasi_produk'] ?? null,
        'deskripsi_produk' => $validated['deskripsi_produk'] ?? null,
        'parameter_produk_id' => $validated['parameter_produk_id'] ?? null,
    ];
    
    // Hapus 'category_ids' dari validasi (sudah diproses terpisah)
    $categoryIds = $validated['category_ids'] ?? [];
    
    // Handle foto utama
    if ($request->hasFile('photo_produk')) {
        if ($product->photo_produk) {
            \Storage::disk('public')->delete($product->photo_produk);
        }
        $updateData['photo_produk'] = $request->file('photo_produk')->store('products', 'public');
    }
    
    // Handle parameter produk berdasarkan tipe
    if ($request->filled('tipe_produk')) {
        $parameter = ParameterProduk::where('jenis_produk', $request->tipe_produk)->first();
        if ($parameter) {
            $updateData['parameter_produk_id'] = $parameter->id;
        }
    }
    
    // ✅ Update produk
    $product->update($updateData);
    
    // ✅ SYNC CATEGORIES (many-to-many)
    if (!empty($categoryIds)) {
        $product->categories()->sync($categoryIds);
    }
    
    // SIMPAN FOTO DETAIL (jika ada)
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
    
    // Update accessories - untuk tipe main
    if ($product->tipe_produk === 'main') {
        $allIds = [];
        
        if ($request->filled('accessories')) {
            $accessoryIds = collect($request->accessories)
                ->pluck('accessory_id')
                ->filter()
                ->unique()
                ->values()
                ->toArray();
            $allIds = array_merge($allIds, $accessoryIds);
        }
        
        if ($request->filled('services')) {
            $serviceIds = collect($request->services)
                ->pluck('accessory_id')
                ->filter()
                ->unique()
                ->values()
                ->toArray();
            $allIds = array_merge($allIds, $serviceIds);
        }
        
        $allIds = array_unique($allIds);
        $product->accessories()->sync($allIds);
    }
    
    return redirect()->route('admin.products.show', $product->slug)
        ->with('success', 'Produk berhasil diupdate');
}

    public function show(Product $product)
    {
        $product->load([
            'category',
            'categories',
            'unitData',
            'photos',
            'accessories'
        ]);

        // Pisahkan accessories & services
        $accessories = $product->accessories->where('tipe_produk', 'aksesoris') ->merge($product->accessories->where('tipe_produk', 'main'));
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
    public function getAccessories($productId)
    {
        $product = Product::with(['accessories' => function ($q) {
            $q->select('products.id', 'kode_produk', 'nama_produk', 'harga_price_list', 'unit_id', 'tipe_produk');
        }])->findOrFail($productId);

        $accessories = $product->accessories->map(function ($item) {
            return [
                'id' => $item->id,
                'kode_produk' => $item->kode_produk,
                'nama_produk' => $item->nama_produk,
                'harga' => $item->harga_price_list,
                'unit' => $item->unit,
                'tipe' => $item->tipe_produk
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $accessories
        ]);
    }
    public function calculateHpp(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'tipe_produk' => 'required|string|in:main,aksesoris,services',
                'harga_price_list' => 'required|numeric|min:0'
            ]);

            // Cari parameter berdasarkan tipe produk
            $parameter = ParameterProduk::where('jenis_produk', $request->tipe_produk)->first();

            if (!$parameter) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parameter HPP tidak ditemukan untuk tipe produk ini'
                ]);
            }

            // Hitung HPP: Harga Price List - (Harga Price List * HPP / 100)
            // atau sesuai rumus yang Anda gunakan: harga - (harga * hpp / 100)
            $hppValue = $parameter->hpp_parameter ?? 0;
            $harga = $request->harga_price_list;

            // Rumus: HPP = Harga - (Harga * Persentase)
            $hpp = $harga - ($harga * $hppValue / 100);

            // Atau jika rumusnya langsung: HPP = Harga * Persentase
            // $hpp = $harga * $hppValue / 100;

            return response()->json([
                'success' => true,
                'hpp' => round($hpp, 2),
                'parameter' => [
                    'id' => $parameter->id,
                    'label' => $parameter->jenis_produk_label ?? $parameter->jenis_produk,
                    'hpp_persen' => $parameter->hpp_persen ?? ($hppValue . '%'),
                    'hpp_value' => $hppValue
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

 public function deletePhoto($id, Request $request)
    {
        try {
            $type = $request->input('type');
            
            if ($type === 'main') {
                $product = Product::find($id);
                if ($product && $product->photo_produk) {
                    Storage::disk('public')->delete($product->photo_produk);
                    $product->photo_produk = null;
                    $product->save();
                }
                return response()->json(['success' => true]);
            } 
            elseif ($type === 'detail') {
                // Gunakan model yang sudah di-use
                $photo = ProductPhotoDetail::find($id);
                
                if (!$photo) {
                    return response()->json(['success' => false, 'message' => 'Foto tidak ditemukan'], 404);
                }
                
                // Hapus file
                if ($photo->photo_path && Storage::disk('public')->exists($photo->photo_path)) {
                    Storage::disk('public')->delete($photo->photo_path);
                }
                
                // Hapus dari database
                $photo->delete();
                
                return response()->json(['success' => true]);
            }
            
            return response()->json(['success' => false, 'message' => 'Tipe tidak dikenal'], 400);
            
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    public function getMainProducts()
    {
        $products = Product::where('tipe_produk', 'main')
            ->orWhere('tipe_produk', 'Main')
            ->get(['id', 'nama_produk', 'kode_produk']);
        
        return response()->json($products);
    }
}
