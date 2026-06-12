<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SalesOrder;
use App\Models\Partner;
use App\Models\SbuKoordinator;
use App\Models\Penawaran;
use App\Models\PenawaranItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\OrderSalesTrackingExport;

class OrderSalesTrackingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $userRole = $user->role;
        
        // Data untuk filter dropdown
        $partners = collect();
        $allPartners = collect();
        $sbus = collect();
        
        if ($userRole == 'admin_pusat') {
            // Admin bisa lihat semua SBU dan Partner
            $sbus = SbuKoordinator::orderBy('nama_sbu')->get();
            $allPartners = Partner::with('sbuKoordinator')
                ->orderBy('nama_perusahaan')
                ->get();
            $partners = $allPartners;
        } 
        elseif ($userRole == 'sbu_koordinator') {
            // SBU hanya bisa lihat partner di bawah naungannya
            $sbuId = $user->sbuKoordinator->id ?? null;
            if ($sbuId) {
                $partners = Partner::where('sbu_koordinator_id', $sbuId)
                    ->orderBy('nama_perusahaan')
                    ->get();
            }
            $sbus = SbuKoordinator::where('id', $sbuId)->get();
        } 
        elseif ($userRole == 'partner') {
            // Partner hanya bisa lihat dirinya sendiri
            $partnerId = $user->partner->id ?? null;
            if ($partnerId) {
                $partners = Partner::where('id', $partnerId)->get();
            }
        }
        
        return view('order-sales-tracking.index', compact('partners', 'allPartners', 'sbus'));
    }
    
    /**
     * Get data for DataTable via AJAX
     */
   public function getData(Request $request)
{
    $user = Auth::user();
    $userRole = $user->role;
    
    // Query builder - join dengan penawaran untuk mendapatkan partner_id
    $query = SalesOrder::query()
        ->leftJoin('penawaran', 'sales_orders.no_penawaran', '=', 'penawaran.no_penawaran')
        ->leftJoin('partners', 'penawaran.partner_id', '=', 'partners.id')
        ->leftJoin('sbu_koordinators', 'partners.sbu_koordinator_id', '=', 'sbu_koordinators.id')
        ->select(
            'sales_orders.*',
            'partners.id as partner_id',
            'partners.kode_partner',
            'partners.nama_perusahaan as nama_partner',
            'sbu_koordinators.nama_sbu'
        )
    ->distinct();
    // ========== FILTER PARTNER ==========
    if ($request->filled('partner_id')) {
        $query->where('partners.id', $request->partner_id);
    } 
    elseif ($userRole == 'partner') {
        $partnerId = $user->partner->id ?? null;
        if ($partnerId) {
            $query->where('partners.id', $partnerId);
        }
    }
    elseif ($userRole == 'sbu_koordinator') {
        $sbuId = $user->sbu->id ?? null;
        if ($sbuId) {
            $partnerIds = Partner::where('sbu_koordinator_id', $sbuId)->pluck('id');
            $query->whereIn('partners.id', $partnerIds);
        }
    }
    
    // ========== FILTER SBU (KHUSUS ADMIN) ==========
  if ($userRole == 'admin_pusat' && $request->filled('sbu_id')) {
    $partnerIds = Partner::where('sbu_koordinator_id', $request->sbu_id)->pluck('id');
    
    // Selalu apply whereIn, jika kosong maka tidak akan ada data yang cocok
    $query->whereIn('partners.id', $partnerIds);
}
    
    // ========== FILTER STATUS SO ==========
    if ($request->filled('status_so')) {
        $query->where('sales_orders.status', $request->status_so);
    }
    
    // ========== FILTER NOMOR SO ==========
    if ($request->filled('nomor_so')) {
        $query->where('sales_orders.nomor_so', 'like', '%' . $request->nomor_so . '%');
    }
    
    // ========== FILTER NAMA PROYEK ==========
    if ($request->filled('nama_proyek')) {
        $query->where('sales_orders.nama_proyek', 'like', '%' . $request->nama_proyek . '%');
    }
    
    // ========== FILTER DUE DATE (DARI PIPELINE) ==========
    if ($request->filled('due_date_from')) {
        $query->whereHas('pipeline', function($q) use ($request) {
            $q->where('estimate_const_end', '>=', $request->due_date_from);
        });
    }
    
    if ($request->filled('due_date_to')) {
        $query->whereHas('pipeline', function($q) use ($request) {
            $q->where('estimate_const_end', '<=', $request->due_date_to);
        });
    }
    
    // ========== FILTER TANGGAL SO ==========
    if ($request->filled('tanggal_so_from')) {
        $query->whereDate('sales_orders.tanggal_so', '>=', $request->tanggal_so_from);
    }
    
    if ($request->filled('tanggal_so_to')) {
        $query->whereDate('sales_orders.tanggal_so', '<=', $request->tanggal_so_to);
    }
    
    // ========== PAGINATION ==========
    $perPage = $request->per_page ?? 10;
    $salesOrders = $query->orderBy('sales_orders.created_at', 'desc')->paginate($perPage);
    
// ========== FORMAT DATA ==========
$data = collect($salesOrders->items())->map(function($so) {
    // Hitung grand total = total_setelah_diskon + ppn
    $grandTotal = ($so->total_setelah_diskon ?? 0) + ($so->ppn ?? 0);
    
    // Ambil due date dari pipeline
    $dueDate = null;
    if ($so->pipeline && $so->pipeline->estimate_const_end) {
        $dueDate = $so->pipeline->estimate_const_end;
    }
    
    // Cek apakah ada IR (Item Request) untuk SO ini
    $nomorIr = null;
    if ($so->itemRequest) {
        $nomorIr = $so->itemRequest->nomor_ir;
    }
    
    return [
        'id' => $so->id,
            'slug' => $so->slug,  
        'kode_partner' => $so->kode_partner ?? '-',
        'nama_partner' => $so->nama_partner ?? '-',
        'nama_sbu' => $so->nama_sbu ?? '-',
        'status_so' => $so->status,
        'nomor_so' => $so->nomor_so,
        'nomor_ir' => $nomorIr,  // Tambahkan ini
        'nama_proyek' => $so->nama_proyek ?? '-',
        'sub_total' => (float)($so->subtotal ?? 0),
        'diskon' => (float)($so->diskon ?? 0),
        'ppn' => (float)($so->ppn ?? 0),
        'total_setelah_diskon' => (float)($so->total_setelah_diskon ?? 0),
        'grand_total' => (float)$grandTotal,
        'due_date' => $dueDate,
        'tanggal_so' => $so->tanggal_so,
    ];
});
    
    return response()->json([
        'data' => $data,
        'current_page' => $salesOrders->currentPage(),
        'last_page' => $salesOrders->lastPage(),
        'per_page' => $salesOrders->perPage(),
        'total' => $salesOrders->total(),
        'from' => $salesOrders->firstItem(),
        'to' => $salesOrders->lastItem(),
    ]);
}
    /**
     * Export data to Excel
     */
   public function export(Request $request)
{
    $user = Auth::user();
    $userRole = $user->role;
    
    // Query builder - join dengan penawaran untuk mendapatkan partner_id
    $query = SalesOrder::query()
        ->leftJoin('penawaran', 'sales_orders.no_penawaran', '=', 'penawaran.no_penawaran')
        ->leftJoin('partners', 'penawaran.partner_id', '=', 'partners.id')
        ->leftJoin('sbu_koordinators', 'partners.sbu_koordinator_id', '=', 'sbu_koordinators.id')
        ->select(
            'sales_orders.*',
            'partners.id as partner_id',
            'partners.kode_partner',
            'partners.nama_perusahaan as nama_partner',
            'sbu_koordinators.nama_sbu'
        );
    
    // ========== FILTER PARTNER ==========
    $filterTexts = [];
    
    if ($request->filled('partner_id')) {
        $partner = Partner::find($request->partner_id);
        $filterTexts[] = 'Partner: ' . ($partner->nama_perusahaan ?? '-');
        $query->where('partners.id', $request->partner_id);
    } 
    elseif ($userRole == 'partner') {
        $partnerId = $user->partner->id ?? null;
        if ($partnerId) {
            $partner = Partner::find($partnerId);
            $filterTexts[] = 'Partner: ' . ($partner->nama_perusahaan ?? '-');
            $query->where('partners.id', $partnerId);
        }
    }
    elseif ($userRole == 'sbu_koordinator') {
        $sbuId = $user->sbu->id ?? null;
        if ($sbuId) {
            $sbu = SbuKoordinator::find($sbuId);
            $filterTexts[] = 'SBU: ' . ($sbu->nama_sbu ?? '-');
            $partnerIds = Partner::where('sbu_koordinator_id', $sbuId)->pluck('id');
            $query->whereIn('partners.id', $partnerIds);
        }
    }
    
    // ========== FILTER SBU ==========
    if ($userRole == 'admin_pusat' && $request->filled('sbu_id')) {
        $sbu = SbuKoordinator::find($request->sbu_id);
        $filterTexts[] = 'SBU: ' . ($sbu->nama_sbu ?? '-');
        $partnerIds = Partner::where('sbu_koordinator_id', $request->sbu_id)->pluck('id');
        if ($partnerIds->isNotEmpty()) {
            $query->whereIn('partners.id', $partnerIds);
        }
    }
    
    // ========== FILTER STATUS SO ==========
    $statusLabels = [
        'down_payment' => 'Down Payment',
        'full_payment' => 'Full Payment',
        'packing' => 'Packing',
        'on_shipment' => 'On Shipment',
        'completed' => 'Complete/Delivery',
        'canceled' => 'Canceled',
        'invoice' => 'Invoice'
    ];
    
    if ($request->filled('status_so')) {
        $filterTexts[] = 'Status SO: ' . ($statusLabels[$request->status_so] ?? $request->status_so);
        $query->where('sales_orders.status', $request->status_so);
    }
    
    // ========== FILTER NOMOR SO ==========
    if ($request->filled('nomor_so')) {
        $filterTexts[] = 'Nomor SO: ' . $request->nomor_so;
        $query->where('sales_orders.nomor_so', 'like', '%' . $request->nomor_so . '%');
    }
    
    // ========== FILTER NAMA PROYEK ==========
    if ($request->filled('nama_proyek')) {
        $filterTexts[] = 'Nama Proyek: ' . $request->nama_proyek;
        $query->where('sales_orders.nama_proyek', 'like', '%' . $request->nama_proyek . '%');
    }
    
    // ========== FILTER DUE DATE ==========
    if ($request->filled('due_date_from') && $request->filled('due_date_to')) {
        $filterTexts[] = 'Due Date: ' . $request->due_date_from . ' s/d ' . $request->due_date_to;
        $query->whereHas('pipeline', function($q) use ($request) {
            $q->where('estimate_const_end', '>=', $request->due_date_from)
              ->where('estimate_const_end', '<=', $request->due_date_to);
        });
    } elseif ($request->filled('due_date_from')) {
        $filterTexts[] = 'Due Date Dari: ' . $request->due_date_from;
        $query->whereHas('pipeline', function($q) use ($request) {
            $q->where('estimate_const_end', '>=', $request->due_date_from);
        });
    } elseif ($request->filled('due_date_to')) {
        $filterTexts[] = 'Due Date Sampai: ' . $request->due_date_to;
        $query->whereHas('pipeline', function($q) use ($request) {
            $q->where('estimate_const_end', '<=', $request->due_date_to);
        });
    }
    
    // ========== FILTER TANGGAL SO ==========
    if ($request->filled('tanggal_so_from') && $request->filled('tanggal_so_to')) {
        $filterTexts[] = 'Tanggal SO: ' . $request->tanggal_so_from . ' s/d ' . $request->tanggal_so_to;
        $query->whereDate('sales_orders.tanggal_so', '>=', $request->tanggal_so_from)
              ->whereDate('sales_orders.tanggal_so', '<=', $request->tanggal_so_to);
    } elseif ($request->filled('tanggal_so_from')) {
        $filterTexts[] = 'Tanggal SO Dari: ' . $request->tanggal_so_from;
        $query->whereDate('sales_orders.tanggal_so', '>=', $request->tanggal_so_from);
    } elseif ($request->filled('tanggal_so_to')) {
        $filterTexts[] = 'Tanggal SO Sampai: ' . $request->tanggal_so_to;
        $query->whereDate('sales_orders.tanggal_so', '<=', $request->tanggal_so_to);
    }
    
      $salesOrders = $query->orderBy('sales_orders.created_at', 'desc')->get();
    
    // Variable untuk summary
    $totalSalesOrder = $salesOrders->count();
    $totalSetelahDiskon = 0;
    $totalPPN = 0;
    $totalGrandTotal = 0;
    
    // ========== HITUNG TOTAL LANGSUNG DARI DATABASE ==========
    foreach ($salesOrders as $so) {
        $totalSetelahDiskon += $so->total_setelah_diskon ?? 0;
        $totalPPN += $so->ppn ?? 0;
        $totalGrandTotal += ($so->total_setelah_diskon ?? 0) + ($so->ppn ?? 0);
    }
    
    // Fungsi format Rupiah
    $formatRupiah = function($amount) {
        if (!$amount && $amount !== 0) return '-';
        return 'Rp ' . number_format($amount, 0, ',', '.');
    };
    
    
    // Format data untuk export
    $exportData = [];
    
    // ========== BARIS PERTAMA: FILTER YANG DIGUNAKAN ==========
if (!empty($filterTexts)) {
    $exportData[] = [
        'No' => '',
        'Kode Partner' => 'Filter yang digunakan:',
        'Nama Partner' => '',
        'SBU' => '',
        'Status SO' => '',
        'Nomor SO' => '',
        'Nomor IR' => '',  // TAMBAHKAN
        'Nama Proyek' => '',
        'Sub Total' => '',
        'Diskon %' => '',
        'Diskon Nominal' => '',
        'Total Setelah Diskon' => '',
        'PPN %' => '',
        'PPN' => '',
        'Grand Total' => '',
        'Due Date' => '',
        'Tanggal SO' => '',
    ];
    
    foreach ($filterTexts as $filter) {
        $exportData[] = [
            'No' => '',
            'Kode Partner' => '  • ' . $filter,
            'Nama Partner' => '',
            'SBU' => '',
            'Status SO' => '',
            'Nomor SO' => '',
            'Nomor IR' => '',  // TAMBAHKAN
            'Nama Proyek' => '',
            'Sub Total' => '',
            'Diskon %' => '',
            'Diskon Nominal' => '',
            'Total Setelah Diskon' => '',
            'PPN %' => '',
            'PPN' => '',
            'Grand Total' => '',
            'Due Date' => '',
            'Tanggal SO' => '',
        ];
    }
    
    // Baris kosong setelah filter
    $exportData[] = [
        'No' => '', 'Kode Partner' => '', 'Nama Partner' => '', 'SBU' => '', 
        'Status SO' => '', 'Nomor SO' => '', 'Nomor IR' => '',  // TAMBAHKAN
        'Nama Proyek' => '', 'Sub Total' => '', 'Diskon %' => '', 
        'Diskon Nominal' => '', 'Total Setelah Diskon' => '', 'PPN %' => '', 
        'PPN' => '', 'Grand Total' => '', 'Due Date' => '', 'Tanggal SO' => '',
    ];
}
    
  // ========== HEADER TABEL ==========
$exportData[] = [
    'No' => 'No',
    'Kode Partner' => 'Kode Partner',
    'Nama Partner' => 'Nama Partner',
    'SBU' => 'SBU',
    'Status SO' => 'Status SO',
    'Nomor SO' => 'Nomor SO',
    'Nomor IR' => 'Nomor IR',  // TAMBAHKAN KOLOM NOMOR IR
    'Nama Proyek' => 'Nama Proyek',
    'Sub Total' => 'Sub Total',
    'Diskon %' => 'Diskon %',
    'Diskon Nominal' => 'Diskon Nominal',
    'Total Setelah Diskon' => 'Total Setelah Diskon',
    'PPN %' => 'PPN %',
    'PPN' => 'PPN',
    'Grand Total' => 'Grand Total',
    'Due Date' => 'Due Date',
    'Tanggal SO' => 'Tanggal SO',
];
    // Data detail sales order
    // ========== DATA DETAIL SALES ORDER ==========
foreach ($salesOrders as $index => $so) {
    // Langsung ambil dari database
    $subTotal = $so->subtotal ?? 0;
    $diskonPersen = $so->diskon ?? 0;
    $diskonNominal = $subTotal * ($diskonPersen / 100);
    $totalSetelahDiskonItem = $so->total_setelah_diskon ?? 0;
    $ppnPersen = $so->ppn_persen ?? 11;
    $ppn = $so->ppn ?? 0;
    $grandTotal = $totalSetelahDiskonItem + $ppn;
    
    // Ambil nomor IR dari relasi itemRequest
    $nomorIr = '-';
    if ($so->itemRequest) {
        $nomorIr = $so->itemRequest->nomor_ir ?? '-';
    }
    
    $exportData[] = [
        'No' => $index + 1,
        'Kode Partner' => $so->kode_partner ?? '-',
        'Nama Partner' => $so->nama_partner ?? '-',
        'SBU' => $so->nama_sbu ?? '-',
        'Status SO' => $statusLabels[$so->status] ?? $so->status,
        'Nomor SO' => $so->nomor_so,
        'Nomor IR' => $nomorIr,  // TAMBAHKAN NOMOR IR
        'Nama Proyek' => $so->nama_proyek ?? '-',
        'Sub Total' => $formatRupiah($subTotal),
        'Diskon %' => $diskonPersen . '%',
        'Diskon Nominal' => $formatRupiah($diskonNominal),
        'Total Setelah Diskon' => $formatRupiah($totalSetelahDiskonItem),
        'PPN %' => $ppnPersen . '%',
        'PPN' => $formatRupiah($ppn),
        'Grand Total' => $formatRupiah($grandTotal),
        'Due Date' => $so->pipeline->estimate_const_end ?? '-',
        'Tanggal SO' => $so->tanggal_so,
    ];
}
    
    // Tambahkan baris kosong setelah tabel
  $exportData[] = [
    'No' => '', 'Kode Partner' => '', 'Nama Partner' => '', 'SBU' => '', 
    'Status SO' => '', 'Nomor SO' => '', 'Nomor IR' => '',  // TAMBAHKAN
    'Nama Proyek' => '', 'Sub Total' => '', 'Diskon %' => '', 
    'Diskon Nominal' => '', 'Total Setelah Diskon' => '', 'PPN %' => '', 
    'PPN' => '', 'Grand Total' => '', 'Due Date' => '', 'Tanggal SO' => '',
];
    
    // ========== SUMMARY DI BAWAH (Kolom B dan C) ==========
  $exportData[] = [
    'No' => '',
    'Kode Partner' => 'TOTAL SETELAH DISKON',
    'Nama Partner' => $formatRupiah($totalSetelahDiskon),
    'SBU' => '',
    'Status SO' => '',
    'Nomor SO' => '',
    'Nomor IR' => '',  // TAMBAHKAN
    'Nama Proyek' => '',
    'Sub Total' => '',
    'Diskon %' => '',
    'Diskon Nominal' => '',
    'Total Setelah Diskon' => '',
    'PPN %' => '',
    'PPN' => '',
    'Grand Total' => '',
    'Due Date' => '',
    'Tanggal SO' => '',
];

$exportData[] = [
    'No' => '',
    'Kode Partner' => 'TOTAL PPN',
    'Nama Partner' => $formatRupiah($totalPPN),
    'SBU' => '',
    'Status SO' => '',
    'Nomor SO' => '',
    'Nomor IR' => '',  // TAMBAHKAN
    'Nama Proyek' => '',
    'Sub Total' => '',
    'Diskon %' => '',
    'Diskon Nominal' => '',
    'Total Setelah Diskon' => '',
    'PPN %' => '',
    'PPN' => '',
    'Grand Total' => '',
    'Due Date' => '',
    'Tanggal SO' => '',
];

$exportData[] = [
    'No' => '',
    'Kode Partner' => 'GRAND TOTAL',
    'Nama Partner' => $formatRupiah($totalGrandTotal),
    'SBU' => '',
    'Status SO' => '',
    'Nomor SO' => '',
    'Nomor IR' => '',  // TAMBAHKAN
    'Nama Proyek' => '',
    'Sub Total' => '',
    'Diskon %' => '',
    'Diskon Nominal' => '',
    'Total Setelah Diskon' => '',
    'PPN %' => '',
    'PPN' => '',
    'Grand Total' => '',
    'Due Date' => '',
    'Tanggal SO' => '',
];

$exportData[] = [
    'No' => '',
    'Kode Partner' => 'JUMLAH SALES ORDER',
    'Nama Partner' => $totalSalesOrder,
    'SBU' => '',
    'Status SO' => '',
    'Nomor SO' => '',
    'Nomor IR' => '',  // TAMBAHKAN
    'Nama Proyek' => '',
    'Sub Total' => '',
    'Diskon %' => '',
    'Diskon Nominal' => '',
    'Total Setelah Diskon' => '',
    'PPN %' => '',
    'PPN' => '',
    'Grand Total' => '',
    'Due Date' => '',
    'Tanggal SO' => '',
];
    
    // Konversi ke Collection
    $exportCollection = collect($exportData);
    
    return Excel::download(new OrderSalesTrackingExport($exportCollection), 'order-sales-tracking.xlsx');
}
    /**
     * Get status label
     */
    private function getStatusLabel($status)
    {
        $labels = [
            'down_payment' => 'Down Payment',
            'full_payment' => 'Full Payment',
            'packing' => 'Packing',
            'on_shipment' => 'On Shipment',
            'completed' => 'Complete/Delivery',
            'canceled' => 'Canceled'
        ];
        
        return $labels[$status] ?? $status;
    }

public function getDetail($slug)
{
    try {
        $salesOrder = SalesOrder::where('slug', $slug)->firstOrFail();
        
        // Load trackings dan photos
        $salesOrder->load([
            'trackings' => function($q) {
                $q->orderBy('created_at', 'desc');
            },
            'trackings.photos'
        ]);
        
        // Cari partner dari penawaran (sama seperti di getData)
        $namaPartner = '-';
        $namaSbu = '-';
        $waNumber = null; // Tambahkan variabel untuk nomor WA
        
        if ($salesOrder->no_penawaran) {
            $penawaran = Penawaran::where('no_penawaran', $salesOrder->no_penawaran)
                ->with('partner.sbuKoordinator')
                ->first();
            
            if ($penawaran && $penawaran->partner) {
                $namaPartner = $penawaran->partner->nama_perusahaan ?? '-';
                if ($penawaran->partner->sbuKoordinator) {
                    $namaSbu = $penawaran->partner->sbuKoordinator->nama_sbu ?? '-';
                }
                
                // Ambil nomor WA dari partner
                $partner = $penawaran->partner;
                $waNumber = $partner->phone ?? $partner->no_wa ?? $partner->no_hp ?? null;
                
                // Format nomor WA
                if ($waNumber) {
                    $waNumber = preg_replace('/[^0-9]/', '', $waNumber);
                    if (substr($waNumber, 0, 1) === '0') {
                        $waNumber = '62' . substr($waNumber, 1);
                    } elseif (substr($waNumber, 0, 1) === '8') {
                        $waNumber = '62' . $waNumber;
                    }
                }
            }
        }
        
        // Kumpulkan foto per tracking
        $photos = [];
        foreach ($salesOrder->trackings as $tracking) {
            $photos[$tracking->id] = $tracking->photos;
        }
        
        return response()->json([
            'sales_order' => [
                'id' => $salesOrder->id,
                'slug' => $salesOrder->slug,
                'nomor_so' => $salesOrder->nomor_so,
                'status' => $salesOrder->status,
                'nama_partner' => $namaPartner,
                'nama_sbu' => $namaSbu,
                'nama_proyek' => $salesOrder->nama_proyek,
                'tanggal_so' => $salesOrder->tanggal_so,
                'nomor_resi' => $salesOrder->nomor_resi,
                'jasa_pengiriman' => $salesOrder->jasa_pengiriman,
                'nomor_bpb' => $salesOrder->nomor_bpb,
                'wa_number' => $waNumber, // Tambahkan ini
                'no_penawaran' => $salesOrder->no_penawaran, // Tambahkan ini juga
            ],
            'trackings' => $salesOrder->trackings->map(function($tracking) {
                return [
                    'id' => $tracking->id,
                    'status_so' => $tracking->status_so,
                    'keterangan' => $tracking->keterangan,
                    'rencana_tanggal_kirim' => $tracking->rencana_tanggal_kirim,
                    'created_at' => $tracking->created_at,
                ];
            }),
            'photos' => $photos
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Error in getDetail: ' . $e->getMessage());
        return response()->json([
            'error' => $e->getMessage()
        ], 500);
    }
}
}