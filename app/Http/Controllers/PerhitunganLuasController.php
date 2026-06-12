<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PerhitunganLuasController extends Controller
{
    public function index()
    {
        return view('perhitungan_luas.index');
    }
    
    public function hitung(Request $request)
    {
        $jenis_atap = $request->jenis_atap;
        
        if ($jenis_atap == 1) {
            // Atap Limasan
            return $this->hitungLimasan($request);
        } elseif ($jenis_atap == 2) {
            // Atap Pelana
            return $this->hitungPelana($request);
        } elseif ($jenis_atap == 3) {
            // Atap Limas / Piramid
            return $this->hitungLimasPiramid($request);
        } elseif ($jenis_atap == 4) {
        return $this->hitungSatuKemiringan($request);
    } elseif ($jenis_atap == 5) {
        return $this->hitungKerucut($request);
    } elseif ($jenis_atap == 6) {
        return $this->hitungDome($request);
    }
        
        return response()->json(['success' => false, 'message' => 'Jenis atap tidak ditemukan']);
    }
    
    /**
     * Perhitungan Atap Limasan
     */
    private function hitungLimasan($request)
    {
        // Ambil data dari request
        $panjang = $request->panjang ?? $request->input('panjang', 0);
        $lebar = $request->lebar ?? $request->input('lebar', 0);
        $sudut = $request->sudut ?? $request->input('sudut', 0);
        
        // Rumus 1: variable a = ((lebar/2) * tan(deg2rad(angle)))
        $lebarSetengah = $lebar / 2;
        $rad = deg2rad($sudut);
        $variable_a = $lebarSetengah * tan($rad);
        
        // Rumus 2: panjang sisi miring = SQRT(((lebar/2)*(lebar/2)) + ($variable_a*$variable_a))
        $panjangSisiMiring = sqrt(($lebarSetengah * $lebarSetengah) + ($variable_a * $variable_a));
        
        // Rumus 3: Variable b = panjang - lebar
        $variable_b = $panjang - $lebar;
        
        // Rumus 4: variable c = (panjang + variable b) / 2
        $variable_c = ($panjang + $variable_b) / 2;
        
        // Rumus 5: variable d = (panjang sisi miring x variable c) x 2
        $variable_d = ($panjangSisiMiring * $variable_c) * 2;
        
        // Rumus 6: variable e = (lebar x panjang sisi miring x 0.5) x 2
        $variable_e = ($lebar * $panjangSisiMiring * 0.5) * 2;
        
        // Rumus 7: luas atap = variable d + variable e
        $luasAtap = $variable_d + $variable_e;
        
        // Perhitungan STARTING
        $starting = ($lebar * 2) + ($panjang * 2);
        
        // FLASHING = STARTING
        $flashing = $starting;
        
        // Perhitungan NOK DAN JURAI
        $variable_k = ($lebarSetengah * $lebarSetengah) + ($panjangSisiMiring * $panjangSisiMiring);
        $variable_l = sqrt($variable_k);
        $nokJurai = ($variable_l * 4) + $variable_b;
        
        // Simpan ke session
        $hasil = [
            'success' => true,
            'jenis_atap' => 'Atap Limasan',
            'panjang' => round($panjang, 2),
            'lebar' => round($lebar, 2),
            'sudut' => round($sudut, 2),
            'lebar_setengah' => round($lebarSetengah, 2),
            'variable_a' => round($variable_a, 2),
            'panjang_sisi_miring' => round($panjangSisiMiring, 2),
            'variable_b' => round($variable_b, 2),
            'variable_c' => round($variable_c, 2),
            'variable_d' => round($variable_d, 2),
            'variable_e' => round($variable_e, 2),
            'luas_atap' => round($luasAtap, 2),
            'starting' => round($starting, 2),
            'flashing' => round($flashing, 2),
            'variable_k' => round($variable_k, 2),
            'variable_l' => round($variable_l, 2),
            'nok_jurai' => round($nokJurai, 2),
        ];
        
        session(['hasil_limasan' => $hasil]);
        return back()->with('hasil_limasan', $hasil);
    }
    
    /**
     * Perhitungan Atap Pelana
     */
    private function hitungPelana($request)
    {
        // Ambil data dari request
        $panjang = $request->panjang ?? $request->input('panjang', 0);
        $lebar = $request->lebar ?? $request->input('lebar', 0);
        $sudut = $request->sudut ?? $request->input('sudut', 0);
        
        // variable_b_pelana = lebar / 2
        $variable_b_pelana = $lebar / 2;
        
        // variable_a_pelana = variable_b_pelana * tan(deg2rad(sudut))
        $rad = deg2rad($sudut);
        $variable_a_pelana = $variable_b_pelana * tan($rad);
        
        // panjang sisi miring = sqrt((variable_a_pelana^2) + (variable_b_pelana^2))
        $panjangSisiMiring = sqrt(($variable_a_pelana * $variable_a_pelana) + ($variable_b_pelana * $variable_b_pelana));
        
        // luas atap = (panjang sisi miring x 2) x panjang
        $luasAtap = ($panjangSisiMiring * 2) * $panjang;
        
        // starting = (panjang sisi miring x 4) + (panjang x 2)
        $starting = ($panjangSisiMiring * 4) + ($panjang * 2);
        
        // flashing = starting
        $flashing = $starting;
        
        // nok dan jurai = panjang
        $nokJurai = $panjang;
        
        // Simpan ke session
        $hasil = [
            'success' => true,
            'jenis_atap' => 'Atap Pelana',
            'panjang' => round($panjang, 2),
            'lebar' => round($lebar, 2),
            'sudut' => round($sudut, 2),
            'variable_b_pelana' => round($variable_b_pelana, 2),
            'variable_a_pelana' => round($variable_a_pelana, 2),
            'panjang_sisi_miring' => round($panjangSisiMiring, 2),
            'luas_atap' => round($luasAtap, 2),
            'starting' => round($starting, 2),
            'flashing' => round($flashing, 2),
            'nok_jurai' => round($nokJurai, 2),
        ];
        
        session(['hasil_pelana' => $hasil]);
        return back()->with('hasil_pelana', $hasil);
    }
    
    /**
     * Perhitungan Atap Limas / Piramid
     * Rumus:
     * panjang sisi miring sama dengan rumus pelana
     * luas area = ((panjang * 0.5) x panjang sisi miring) x 4
     * starting = panjang x 2
     * nok dan jurai = (sqrt(((panjang*0.5)x(panjang*0.5))+((panjang sisi miring x panjang sisi miring)))) x 4
     * flashing = starting
     */
    private function hitungLimasPiramid($request)
    {
        // Ambil data dari request
        $panjang = $request->panjang ?? $request->input('panjang', 0);
        $lebar = $request->lebar ?? $request->input('lebar', 0);
        $sudut = $request->sudut ?? $request->input('sudut', 0);
        
        // variable_b_limas = lebar / 2
        $variable_b_limas = $lebar / 2;
        
        // variable_a_limas = variable_b_limas * tan(deg2rad(sudut))
        $rad = deg2rad($sudut);
        $variable_a_limas = $variable_b_limas * tan($rad);
        
        // panjang sisi miring = sqrt((variable_a_limas^2) + (variable_b_limas^2))
        $panjangSisiMiring = sqrt(($variable_a_limas * $variable_a_limas) + ($variable_b_limas * $variable_b_limas));
        
        // luas area = ((panjang * 0.5) x panjang sisi miring) x 4
        $luasAtap = (($panjang * 0.5) * $panjangSisiMiring) * 4;
        
        // starting = panjang x 2
        $starting = ($panjang * 2)+($lebar * 2);
        
        // flashing = starting
        $flashing = $starting;
        
        // nok dan jurai = (sqrt(((panjang*0.5)x(panjang*0.5))+((panjang sisi miring x panjang sisi miring)))) x 4
        $setengahPanjang = $panjang * 0.5;
        $nokJuraiKuadrat = ($setengahPanjang * $setengahPanjang) + ($panjangSisiMiring * $panjangSisiMiring);
        $nokJurai = sqrt($nokJuraiKuadrat) * 4;
        
        // Simpan ke session
        $hasil = [
            'success' => true,
            'jenis_atap' => 'Atap Limas / Piramid',
            'panjang' => round($panjang, 2),
            'lebar' => round($lebar, 2),
            'sudut' => round($sudut, 2),
            'variable_b_limas' => round($variable_b_limas, 2),
            'variable_a_limas' => round($variable_a_limas, 2),
            'panjang_sisi_miring' => round($panjangSisiMiring, 2),
            'luas_atap' => round($luasAtap, 2),
            'starting' => round($starting, 2),
            'flashing' => round($flashing, 2),
            'nok_jurai' => round($nokJurai, 2),
        ];
        
        session(['hasil_limas' => $hasil]);
        return back()->with('hasil_limas', $hasil);
    }
    private function hitungSatuKemiringan($request)
{
    // Ambil data dari request
    $panjang = $request->panjang ?? $request->input('panjang', 0);
    $lebar = $request->lebar ?? $request->input('lebar', 0);
    $sudut = $request->sudut ?? $request->input('sudut', 0);
    
    // variable_a = lebar x tan(deg2rad(sudut))
    $rad = deg2rad($sudut);
    $variable_a = $lebar * tan($rad);
    
    // panjang sisi kemiringan = sqrt((lebar x lebar) + (variable_a x variable_a))
    $panjangSisiMiring = sqrt(($lebar * $lebar) + ($variable_a * $variable_a));
    
    // luas area = panjang x panjang sisi kemiringan
    $luasAtap = $panjang * $panjangSisiMiring;
    
    // starting = (panjang x 2) + (panjang sisi miring x 2)
    $starting = ($panjang * 2) + ($panjangSisiMiring * 2);
    
    // flashing = starting
    $flashing = $starting;
    
    // Nok & Jurai untuk atap satu kemiringan (biasanya tidak ada, bisa pakai panjang)
    $nokJurai = $panjang;
    
    // Simpan ke session
    $hasil = [
        'success' => true,
        'jenis_atap' => 'Atap Satu Kemiringan',
        'panjang' => round($panjang, 2),
        'lebar' => round($lebar, 2),
        'sudut' => round($sudut, 2),
        'variable_a' => round($variable_a, 2),
        'panjang_sisi_miring' => round($panjangSisiMiring, 2),
        'luas_atap' => round($luasAtap, 2),
        'starting' => round($starting, 2),
        'flashing' => round($flashing, 2),
        'nok_jurai' => round($nokJurai, 2),
    ];
    
    session(['hasil_satu_kemiringan' => $hasil]);
    return back()->with('hasil_satu_kemiringan', $hasil);
}
/**
 * Perhitungan Atap Kerucut
 * Rumus:
 * variable_a = (diameter/2) x (diameter/2)
 * variable_b = (tinggi x tinggi)
 * panjang sisi miring = sqrt(variable_a + variable_b)
 * luas area = (22/7) x (diameter/2) x panjang sisi miring
 * nok dan jurai = panjang sisi miring x 2
 * starting = 2 x 3.14 x (diameter/2)
 * flashing = starting
 */
private function hitungKerucut($request)
{
    // Ambil data dari request
    $tinggi = $request->tinggi ?? $request->input('tinggi', 0);
    $diameter = $request->diameter ?? $request->input('diameter', 0);
    $sudut = $request->sudut ?? $request->input('sudut', 0);
    
    // variable_a = (diameter/2) x (diameter/2)
    $jariJari = $diameter / 2;
    $variable_a = $jariJari * $jariJari;
    
    // variable_b = (tinggi x tinggi)
    $variable_b = $tinggi * $tinggi;
    
    // panjang sisi miring = sqrt(variable_a + variable_b)
    $panjangSisiMiring = sqrt($variable_a + $variable_b);
    
    // luas area = (22/7) x (diameter/2) x panjang sisi miring
    $luasAtap = (22/7) * $jariJari * $panjangSisiMiring;
    
    // nok dan jurai = panjang sisi miring x 2
    $nokJurai = $panjangSisiMiring * 2;
    
    // starting = 2 x 3.14 x (diameter/2)
    $starting = 2 * 3.14 * $jariJari;
    
    // flashing = starting
    $flashing = $starting;
    
    // Simpan ke session
    $hasil = [
        'success' => true,
        'jenis_atap' => 'Atap Kerucut',
        'tinggi' => round($tinggi, 2),
        'diameter' => round($diameter, 2),
        'sudut' => round($sudut, 2),
        'jari_jari' => round($jariJari, 2),
        'variable_a' => round($variable_a, 2),
        'variable_b' => round($variable_b, 2),
        'panjang_sisi_miring' => round($panjangSisiMiring, 2),
        'luas_atap' => round($luasAtap, 2),
        'starting' => round($starting, 2),
        'flashing' => round($flashing, 2),
        'nok_jurai' => round($nokJurai, 2),
    ];
    
    session(['hasil_kerucut' => $hasil]);
    return back()->with('hasil_kerucut', $hasil);
}
/**
 * Perhitungan Atap Dome / Setengah Lingkaran
 * Rumus:
 * luas area = 2 x (22/7) x (diameter/2) x tinggi
 * starting = 2 x (22/7) x (diameter/2)
 * flashing = starting
 */
private function hitungDome($request)
{
    // Ambil data dari request
    $diameter = $request->diameter ?? $request->input('diameter', 0);
    $tinggi = $request->tinggi ?? $request->input('tinggi', 0);
    $sudut = $request->sudut ?? $request->input('sudut', 0);
    
    // Jari-jari = diameter / 2
    $jariJari = $diameter / 2;
    
    // luas area = 2 x (22/7) x (diameter/2) x tinggi
    $luasAtap = 2 * (22/7) * $jariJari * $tinggi;
    
    // starting = 2 x (22/7) x (diameter/2)
    $starting = 2 * (22/7) * $jariJari;
    
    // flashing = starting
    $flashing = $starting;
    
    // Nok & Jurai untuk dome (biasanya tidak ada, bisa pakai keliling lingkaran)
    $nokJurai = 2 * (22/7) * $jariJari;
    
    // Simpan ke session
    $hasil = [
        'success' => true,
        'jenis_atap' => 'Atap Dome / Setengah Lingkaran',
        'diameter' => round($diameter, 2),
        'tinggi' => round($tinggi, 2),
        'jari_jari' => round($jariJari, 2),
        'luas_atap' => round($luasAtap, 2),
        'starting' => round($starting, 2),
        'flashing' => round($flashing, 2),
        'nok_jurai' => round($nokJurai, 2),
    ];
    
    session(['hasil_dome' => $hasil]);
    return back()->with('hasil_dome', $hasil);
}
public function getProductsByBrand($brand)
{
    $products = DB::table('products')
        ->where('tipe_produk', 'main')
        ->where('nama_produk', 'ilike', '%' . $brand . '%')
        ->select('id', 'nama_produk', 'harga_price_list', 'unit_id')
        ->get();
    
    return response()->json($products);
}
   public function getAccessoriesByProduct($productId)
    {
        $accessories = DB::table('product_accessories')
            ->join('products', 'product_accessories.accessory_id', '=', 'products.id')
            ->leftJoin('categories', 'products.kategori_id', '=', 'categories.id')
            ->leftJoin('mst_unit', 'products.unit_id', '=', 'mst_unit.unit_id')
            ->where('product_accessories.product_id', $productId)
            ->select(
                'products.id',
                'products.nama_produk as name',
                'products.harga_price_list as price',
                'products.unit_id',
                'categories.category_name as kategori_name',
                'mst_unit.unit_name as unit_name'
            )
            ->get();
        
        return response()->json([
            'success' => true,
            'accessories' => $accessories
        ]);
    }
public function hitungQtyIko(Request $request, $productId)
{
    Log::info('========== START HITUNG QTY IKO ==========');
    
    // Ambil dari REQUEST
    $luasAtap = $request->luas_atap ?? 0;
    $waste = $request->waste ?? 0;
    $sudutKemiringan = $request->sudut_kemiringan ?? 0;
    $panjangStarter = $request->starting ?? 0; // untuk shingle stick
    
    Log::info('REQUEST DATA:', [
        'luas_atap' => $luasAtap,
        'waste' => $waste,
        'sudut_kemiringan' => $sudutKemiringan,
        'panjang_starter' => $panjangStarter,
        'product_id' => $productId,
    ]);
    
    // Ambil produk utama dari database
    $product = DB::table('products')->where('id', $productId)->first();
    
    if (!$product) {
        Log::error('PRODUK UTAMA TIDAK DITEMUKAN! ID: ' . $productId);
        return response()->json(['success' => false, 'message' => 'Produk tidak ditemukan'], 404);
    }
    
    Log::info('Produk utama DITEMUKAN:', [
        'id' => $product->id,
        'nama_produk' => $product->nama_produk,
        'satuan_terkecil' => $product->satuan_terkecil ?? 'NULL'
    ]);
    
    // Hitung QTY produk utama
    $satuanTerkecilUtama = $product->satuan_terkecil ?? 0.5;
    if (empty($satuanTerkecilUtama) || $satuanTerkecilUtama <= 0) {
        $satuanTerkecilUtama = 0.5;
    }
    
    // Rumus produk utama: (Luas Atap / Satuan Terkecil) + Waste
    $luasDenganSatuanUtama = $luasAtap / $satuanTerkecilUtama;
    $qtyUtama = $luasDenganSatuanUtama + ($luasDenganSatuanUtama * $waste / 100);
    
    Log::info('Perhitungan produk utama:', [
        'luas_atap' => $luasAtap,
        'satuan_terkecil' => $satuanTerkecilUtama,
        'qty_utama' => $qtyUtama
    ]);
    
    // Ambil unit produk utama
    $unitUtama = DB::table('mst_unit')->where('unit_id', $product->unit_id)->first();
    
    // Tentukan variable paku berdasarkan sudut kemiringan
    if ($sudutKemiringan < 45) {
        $variablePaku = 20;
    } else {
        $variablePaku = 13.4;
    }
    Log::info('Variable paku:', ['sudut' => $sudutKemiringan, 'variable' => $variablePaku]);
    
    // ========== LOGIKA AKSESORIS ==========
    $accessories = DB::table('product_accessories')
        ->where('product_id', $productId)
        ->get();
    
    Log::info('Product_accessories ditemukan: ' . $accessories->count() . ' record');
    
    $aksesoris = [];
    
    foreach ($accessories as $acc) {
        $productArea = DB::table('product_area')
            ->where('product_id', $acc->accessory_id)
            ->first();
        
        if (!$productArea) {
            continue;
        }
        
        $aksesorisProduct = DB::table('products')->where('id', $acc->accessory_id)->first();
        
        if (!$aksesorisProduct) {
            continue;
        }
        
        $areaType = $productArea->area_type;
        $qtyAksesoris = 0;
        
        // Rumus berdasarkan area_type
        switch ($areaType) {
            case 'starter':
                // STARTER: Luas Atap / Satuan Terkecil (TANPA WASTE)
                $satuanTerkecilAksesoris = $aksesorisProduct->satuan_terkecil ?? 0.5;
                if (empty($satuanTerkecilAksesoris) || $satuanTerkecilAksesoris <= 0) {
                    $satuanTerkecilAksesoris = 0.5;
                }
                $qtyAksesoris = $luasAtap / $satuanTerkecilAksesoris;
                Log::info('STARTER:', [
                    'satuan_terkecil' => $satuanTerkecilAksesoris,
                    'qty' => $qtyAksesoris,
                    'waste' => 'TANPA WASTE'
                ]);
                break;
                
            case 'underlayer':
                // UNDERLAYER: (Luas Atap / Satuan Terkecil) + WASTE
                $satuanTerkecilAksesoris = $aksesorisProduct->satuan_terkecil ?? 0.5;
                if (empty($satuanTerkecilAksesoris) || $satuanTerkecilAksesoris <= 0) {
                    $satuanTerkecilAksesoris = 0.5;
                }
                $luasDenganSatuan = $luasAtap / $satuanTerkecilAksesoris;
                $qtyAksesoris = $luasDenganSatuan + ($luasDenganSatuan * $waste / 100);
                Log::info('UNDERLAYER:', [
                    'satuan_terkecil' => $satuanTerkecilAksesoris,
                    'qty' => $qtyAksesoris,
                    'waste' => $waste . '%'
                ]);
                break;
                
            case 'paku':
                // PAKU: (Luas Atap / Variable Paku) + WASTE
                $luasDenganSatuanPaku = $luasAtap / $variablePaku;
                $qtyAksesoris = $luasDenganSatuanPaku + ($luasDenganSatuanPaku * $waste / 100);
                Log::info('PAKU:', [
                    'variable_paku' => $variablePaku,
                    'qty' => $qtyAksesoris,
                    'waste' => $waste . '%'
                ]);
                break;
                
            case 'shingle_stick':
                // SHINGLE STICK: Panjang Starter / Satuan Terkecil (TANPA WASTE)
                $satuanTerkecilAksesoris = $aksesorisProduct->satuan_terkecil ?? 0.5;
                if (empty($satuanTerkecilAksesoris) || $satuanTerkecilAksesoris <= 0) {
                    $satuanTerkecilAksesoris = 0.5;
                }
                $qtyAksesoris = $panjangStarter / $satuanTerkecilAksesoris;
                Log::info('SHINGLE STICK:', [
                    'panjang_starter' => $panjangStarter,
                    'satuan_terkecil' => $satuanTerkecilAksesoris,
                    'qty' => $qtyAksesoris,
                    'waste' => 'TANPA WASTE'
                ]);
                break;
                
            default:
                Log::info('Skip area_type: ' . $areaType . ' (belum diimplementasikan)');
                continue 2;
        }
        
        $unitAksesoris = DB::table('mst_unit')->where('unit_id', $aksesorisProduct->unit_id)->first();
        
        $aksesoris[] = [
            'nama' => $aksesorisProduct->nama_produk,
            'area_type' => $areaType,
            'qty' => round($qtyAksesoris, 2),
            'unit' => $unitAksesoris->unit_name ?? 'pcs',
            'harga' => $aksesorisProduct->harga_price_list,
            'total' => round($qtyAksesoris * $aksesorisProduct->harga_price_list, 2)
        ];
    }
    
    Log::info('Final aksesoris:', ['data' => $aksesoris]);
    Log::info('========== END HITUNG QTY IKO ==========');
    
    return response()->json([
        'success' => true,
        'product_name' => $product->nama_produk,
        'qty_utama' => round($qtyUtama, 2),
        'unit_utama' => $unitUtama->unit_name ?? 'm²',
        'price_utama' => $product->harga_price_list,
        'total_utama' => round($qtyUtama * $product->harga_price_list, 2),
        'aksesoris' => $aksesoris
    ]);
}
}