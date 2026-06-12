<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\Traits\LogsActivity; 


class SalesOrder extends Model
{
    use HasFactory;
      use LogsActivity;  // Gunakan trait

    protected $fillable = [
        'slug', 
        'kode_wilayah', 
        'nomor_so',
        'tanggal_so',
        'nomor_ref_pelanggan',
        'no_penawaran',
        'nomor_kontrak',
        'tanggal_kontrak',
        'syarat_pembayaran',
        'pemesan',
        'npwp',
        'nomor_proyek',
        'nama_proyek',
        'alamat_proyek',

        // FIELD BARU
        'subtotal',
        'diskon',
        'total_setelah_diskon',
        'ppn_persen',
        'ppn',
        'total',

        'nomor_bpb',
        'bukti_pembayaran',
        'status',


        'user_create',
        'user_update',

        'nomor_resi',
        'jasa_pengiriman',
        'alasan'

    ];

    protected $casts = [
        'tanggal_so' => 'date',
        'tanggal_kontrak' => 'date',

        'subtotal' => 'decimal:2',
        'diskon' => 'decimal:2',
        'total_setelah_diskon' => 'decimal:2',
        'ppn_persen' => 'decimal:2',
        'ppn' => 'decimal:2',
        'total' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    const STATUS_INVOICE = 'invoice';
    const STATUS_DOWN_PAYMENT = 'down_payment';
    const STATUS_FULL_PAYMENT = 'full_payment';
    const STATUS_PREPARETION = 'preparetion';
    const STATUS_PACKING = 'packing';
    const STATUS_ON_SHIPMENT = 'on_shipment';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELED = 'canceled';

    public static function getStatusList()
    {
        return [
            self::STATUS_INVOICE => 'Invoice',
            self::STATUS_DOWN_PAYMENT => 'Down Payment',
            self::STATUS_FULL_PAYMENT => 'Full Payment',
            self::STATUS_PREPARETION => 'Preparetion',
            self::STATUS_PACKING => 'Packing',  
            self::STATUS_ON_SHIPMENT => 'On Shipment',
            self::STATUS_COMPLETED => 'Completed/Delivered',
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */
    public function getBuktiPembayaranUrlAttribute()
    {
        return $this->bukti_pembayaran ? asset('storage/' . $this->bukti_pembayaran) : null;
    }
    
    public function items()
    {
        return $this->hasMany(SalesOrderItem::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'user_create');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'user_update');
    }

    // Relasi ke partner (jika ada)
    public function partner()
    {
        return $this->belongsTo(Partner::class, 'partner_id');
    }

    public function documents()
    {
        return $this->hasMany(SalesOrderDocument::class);
    }

    public function itemRequests()
    {
        return $this->hasMany(ItemRequest::class, 'nomor_ref_so', 'nomor_so');
    }

    public function lastItemRequest()
    {
        return $this->belongsTo(ItemRequest::class, 'last_item_request_id');
    }

    public function pipeline()
    {
        return $this->belongsTo(MstPipeline::class, 'nomor_proyek', 'pipeline_code');
    }
    /*
    |--------------------------------------------------------------------------
    | SCOPES - FILTER BERDASARKAN ROLE
    |--------------------------------------------------------------------------
    */

    /**
     * Scope untuk membatasi data berdasarkan role partner
     * Partner hanya bisa melihat data yang dia buat atau data partner-nya
     */
    public function scopeByPartner($query)
    {
        $user = Auth::user();

        if ($user && $user->isPartner()) {
            // Asumsi: ada relasi ke partner atau field user_create
            // Sesuaikan dengan struktur database Anda

            // Opsi 1: Jika ada field partner_id di sales_orders
            if (Schema::hasColumn('sales_orders', 'partner_id')) {
                return $query->where('partner_id', $user->partner_id);
            }

            // Opsi 2: Jika menggunakan user_create
            return $query->where('user_create', $user->id);
        }

        return $query;
    }
// app/Models/SalesOrder.php

/**
 * Get formatted wilayah (kode_wilayah - provinsi, kabupaten)
 */
public function getFormattedWilayahAttribute()
{
    if (empty($this->kode_wilayah) || $this->kode_wilayah === '00.00') {
        return '00.00 - (Belum terdeteksi)';
    }

    // Parse kode_wilayah (format: 36.72 atau 36.72-001)
    $kodeWilayah = $this->kode_wilayah;
    if (strpos($kodeWilayah, '-') !== false) {
        $kodeWilayah = explode('-', $kodeWilayah)[0];
    }

    // Cari di tabel wilayah_indo berdasarkan kode
    $wilayah = \App\Models\WilayahIndo::where('kode', $kodeWilayah)->first();
    
    if (!$wilayah) {
        return $this->kode_wilayah . ' - (Wilayah tidak ditemukan)';
    }

    // Cari provinsi (parent dari kabupaten)
    $provinsi = null;
    if ($wilayah->parent_id) {
        $provinsi = \App\Models\WilayahIndo::find($wilayah->parent_id);
    }

    $kabupaten = $wilayah->nama;
    $provinsiNama = $provinsi ? $provinsi->nama : '';

    return $this->kode_wilayah . ' - ' . $provinsiNama . ', ' . $kabupaten;
}

    /**
     * Get raw wilayah data (untuk keperluan lain)
     */
public function getWilayahDataAttribute()
{
    if (empty($this->kode_wilayah) || $this->kode_wilayah === '00.00') {
        return null;
    }

    $kodeWilayah = $this->kode_wilayah;
    if (strpos($kodeWilayah, '-') !== false) {
        $kodeWilayah = explode('-', $kodeWilayah)[0];
    }

    return \App\Models\WilayahIndo::where('kode', $kodeWilayah)->first();
}
    /**
     * Scope untuk membatasi data berdasarkan role SBU
     * SBU bisa melihat semua data (read-only)
     */
    public function scopeBySbu($query)
    {
        // SBU bisa melihat semua data, tidak perlu filter
        return $query;
    }

    /**
     * Scope untuk membatasi data berdasarkan role Admin
     * Admin bisa melihat semua data
     */
    public function scopeByAdmin($query)
    {
        // Admin bisa melihat semua data
        return $query;
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'pemesan', 'id');
    }

    /**
     * Scope untuk menerapkan filter berdasarkan role user yang login
     */
    public function scopeApplyRoleFilter($query)
    {
        $user = Auth::user();

        if (!$user) {
            return $query;
        }

        switch ($user->role) {
            case 'ROLE_PARTNER':
                return $query->byPartner();
            case 'ROLE_SBU':
                return $query->bySbu();
            case 'ROLE_ADMIN':
                return $query->byAdmin();
            default:
                return $query;
        }
    }


    public function scopeFilterByUserRole($query, $user)
    {
        if (!$user) {
            return $query;
        }

        // Admin: lihat semua data
        if ($user->isAdmin()) {
            return $query;
        }

        // Partner: lihat data yang dibuat sendiri
        if ($user->isPartner()) {
            return $query->where('sales_orders.user_create', $user->id);
        }

        // SBU Koordinator: lihat data dari partner-partner di bawahnya
        if ($user->isSbu()) {
            // Cari semua partner yang memiliki sbu_koordinator_id = user->sbu_id
            // Karena di tabel User, sbu_id menyimpan ID sbu_koordinator
            $partnerIds = Partner::where('sbu_koordinator_id', $user->sbu_id)
                ->pluck('id')
                ->toArray();

            // Cari semua user yang memiliki partner_id di daftar partnerIds
            $userIds = User::whereIn('partner_id', $partnerIds)
                ->pluck('id')
                ->toArray();

            return $query->whereIn('sales_orders.user_create', $userIds);
        }

        // Default: tidak ada akses
        return $query->whereRaw('1 = 0');
    }


    /*
    |--------------------------------------------------------------------------
    | AUTO HANDLE USER CREATE & UPDATE
    |--------------------------------------------------------------------------
    */

    protected static function booted()
    {
        static::creating(function ($model) {
            if (auth()->check()) {
                $model->user_create = auth()->id();
            }

            // Generate slug random 12 karakter
            if (empty($model->slug)) {
                $model->slug = Str::random(12);
            }

            // Generate kode_wilayah dari nomor_so jika ada
            if (empty($model->kode_wilayah) && !empty($model->nomor_so)) {
                if (preg_match('/SO\/ATL\/([\d.]+)\//', $model->nomor_so, $matches)) {
                    $model->kode_wilayah = $matches[1];
                }
            }
        });

        static::updating(function ($model) {
            // Cek jika status berubah dari completed (tidak bisa diubah)
            if ($model->getOriginal('status') === self::STATUS_COMPLETED) {
                throw new \Exception('Sales Order sudah completed/delivered dan tidak dapat diubah.');
            }

            // Cek jika status berubah dari canceled (tidak bisa diubah)
            if ($model->getOriginal('status') === self::STATUS_CANCELED) {
                throw new \Exception('Sales Order sudah canceled dan tidak dapat diubah.');
            }

            if (auth()->check()) {
                $model->user_update = auth()->id();
            }
        });

        static::deleting(function ($model) {
            // Tidak bisa menghapus jika status completed atau canceled
            if (in_array($model->status, [self::STATUS_COMPLETED, self::STATUS_CANCELED])) {
                throw new \Exception('Sales Order tidak dapat dihapus.');
            }
        });
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function getKodeWilayahFromNomorAttribute()
    {
        if ($this->nomor_so && preg_match('/SO\/ATL\/([\d.]+)\//', $this->nomor_so, $matches)) {
            return $matches[1];
        }
        return $this->kode_wilayah ?? '00.00';
    }
    /*
    |--------------------------------------------------------------------------
    | RECALCULATE TOTAL (FINAL VERSION)
    |--------------------------------------------------------------------------
    */

    public function recalculateTotal(): void
    {
        $subtotal = $this->items()->sum('jumlah');

        $diskonHeader = $this->diskon ?? 0;

        $totalSetelahDiskon = $subtotal - $diskonHeader;

        if ($totalSetelahDiskon < 0) {
            $totalSetelahDiskon = 0;
        }

        $ppnPersen = $this->ppn_persen ?? 11;
        $ppn = $totalSetelahDiskon * ($ppnPersen / 100);
        $grandTotal = $totalSetelahDiskon + $ppn;

        $this->subtotal = $subtotal;
        $this->total_setelah_diskon = $totalSetelahDiskon;
        $this->ppn = $ppn;
        $this->total = $grandTotal;

        $this->saveQuietly();
    }

    public function getCreatedAtWibAttribute()
    {
        return $this->created_at ? Carbon::parse($this->created_at)->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') : '-';
    }

    public function getUpdatedAtWibAttribute()
    {
        return $this->updated_at ? Carbon::parse($this->updated_at)->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') : '-';
    }

    public function getCannotGenerateIRMessage()
    {
        $allowedStatusForIR = [
            self::STATUS_DOWN_PAYMENT,
            self::STATUS_FULL_PAYMENT,
            self::STATUS_PACKING,
            self::STATUS_ON_SHIPMENT,
        ];

        if (!in_array($this->status, $allowedStatusForIR)) {
            $statusLabels = [
                self::STATUS_INVOICE => 'Invoice',
                self::STATUS_COMPLETED => 'Completed/Delivered',
                self::STATUS_CANCELED => 'Canceled',
            ];
            $currentStatus = $statusLabels[$this->status] ?? $this->status;
            return "Status Sales Order saat ini adalah '{$currentStatus}'. Item Request hanya dapat dibuat jika status: " . implode(', ', [
                self::STATUS_DOWN_PAYMENT => 'Down Payment',
                self::STATUS_FULL_PAYMENT => 'Full Payment',
                self::STATUS_PACKING => 'Packing',
                self::STATUS_ON_SHIPMENT => 'On Shipment',
            ]);
        }

        if (!$this->hasDocuments()) {
            return "Belum ada dokumen yang diupload. Silakan upload dokumen terlebih dahulu sebelum membuat Item Request.";
        }

        return "Tidak dapat membuat Item Request.";
    }

    // Method untuk cek status SO
    public function getStatusLabelForIRAttribute()
    {
        $statusLabels = [
            self::STATUS_INVOICE => 'Invoice (Belum bisa buat IR)',
            self::STATUS_DOWN_PAYMENT => 'Down Payment (Bisa buat IR)',
            self::STATUS_FULL_PAYMENT => 'Full Payment (Bisa buat IR)',
            self::STATUS_PACKING => 'Packing (Bisa buat IR)',
            self::STATUS_ON_SHIPMENT => 'On Shipment (Bisa buat IR)',
            self::STATUS_COMPLETED => 'Completed (Selesai)',
            self::STATUS_CANCELED => 'Canceled (Dibatalkan)',
        ];

        return $statusLabels[$this->status] ?? $this->status;
    }
    /**
     * Hitung laba rugi per item dan total
     */
    public function getProfitLossAttribute()
    {
        $profitLossItems = [];
        $totalHargaJual = 0;
        $totalHpp = 0;
        $totalLabaRugi = 0;

        foreach ($this->items as $item) {
            $product = $item->product;

            // Ambil HPP dari produk (harga_pokok_pembelian)
            $hpp = $item->hpp_produk ?? 0;

            // Hitung harga jual setelah diskon per item
            $hargaJual = $item->harga;
            $diskonPersen = $item->diskon_persen ?? 0;
            $hargaSetelahDiskon = $hargaJual * (1 - ($diskonPersen / 100));

            // Total per item
            $totalHargaJualItem = $hargaSetelahDiskon * $item->qty;
            $totalHppItem = $hpp * $item->qty;
            $labaRugiItem = $totalHargaJualItem - $totalHppItem;

            $profitLossItems[] = [
                'product_id' => $item->product_id,
                'kode_produk' => $item->kode_produk,
                'nama_produk' => $item->nama_produk,
                'qty' => $item->qty,
                'unit' => $item->unit ?? '-',
                'harga_jual' => $hargaJual,
                'diskon_persen' => $diskonPersen,
                'harga_setelah_diskon' => $hargaSetelahDiskon,
                'hpp' => $hpp,
                'total_harga_jual' => $totalHargaJualItem,
                'total_hpp' => $totalHppItem,
                'laba_rugi' => $labaRugiItem,
                'margin_percent' => $hpp > 0 ? round(($labaRugiItem / $totalHppItem) * 100, 2) : 0
            ];

            $totalHargaJual += $totalHargaJualItem;
            $totalHpp += $totalHppItem;
            $totalLabaRugi += $labaRugiItem;
        }

        return [
            'items' => $profitLossItems,
            'total_harga_jual' => $totalHargaJual,
            'total_hpp' => $totalHpp,
            'total_laba_rugi' => $totalLabaRugi,
            'margin_percent' => $totalHpp > 0 ? round(($totalLabaRugi / $totalHpp) * 100, 2) : 0
        ];
    }

    /**
     * Hitung laba rugi (versi sederhana untuk ringkasan)
     */
    public function getProfitLossSummaryAttribute()
    {
        $profitLoss = $this->profit_loss;

        return [
            'total_harga_jual' => $profitLoss['total_harga_jual'],
            'total_hpp' => $profitLoss['total_hpp'],
            'total_laba_rugi' => $profitLoss['total_laba_rugi'],
            'margin_percent' => $profitLoss['margin_percent']
        ];
    }
    public function getPartnerNameAttribute()
    {
        if (empty($this->pemesan)) {
            return '-';
        }

        // Cari customer berdasarkan customer_name
        $customer = Customer::where('customer_name', $this->pemesan)->first();

        if ($customer) {
            // Jika ada company_name, gunakan itu, jika tidak gunakan customer_name
            return $customer->company_name ?? $customer->customer_name;
        }

        // Fallback ke pemesan
        return $this->pemesan;
    }

    /**
     * Check if sales order has any documents
     */
    public function hasDocuments(): bool
    {
        return $this->documents()->count() > 0;
    }

    /**
     * Check if sales order can change to status that allows IR generation
     */
    public function canChangeToStatus($newStatus): bool
    {
        $statusThatRequireDocuments = [
            self::STATUS_DOWN_PAYMENT,
            self::STATUS_FULL_PAYMENT,
            self::STATUS_PACKING,
            self::STATUS_ON_SHIPMENT,
        ];

        // Jika status baru memerlukan dokumen
        if (in_array($newStatus, $statusThatRequireDocuments)) {
            // Cek apakah ada dokumen yang sudah diupload
            if (!$this->hasDocuments()) {
                return false;
            }
        }

        return true;
    }

    /**
     * Get message for document requirement
     */
    public function getDocumentRequirementMessage(): string
    {
        return 'Untuk mengubah status ke ' . implode(', ', [
            self::STATUS_DOWN_PAYMENT => 'Down Payment',
            self::STATUS_FULL_PAYMENT => 'Full Payment',
            self::STATUS_PACKING => 'Packing',
            self::STATUS_ON_SHIPMENT => 'On Shipment',
        ]) . ', Anda harus mengupload dokumen terlebih dahulu.';
    }

    public function canGenerateItemRequest()
    {
        $allowedStatusForIR = [
            self::STATUS_DOWN_PAYMENT,
            self::STATUS_FULL_PAYMENT,
            self::STATUS_PACKING,
            self::STATUS_ON_SHIPMENT,
        ];

        // Cek status
        if (!in_array($this->status, $allowedStatusForIR)) {
            return false;
        }

        // Cek apakah sudah upload dokumen
        if (!$this->hasDocuments()) {
            return false;
        }

        return true;
    }

    public function penawaran()
{
    return $this->belongsTo(Penawaran::class, 'no_penawaran', 'no_penawaran');
}
 public function itemRequest()
    {
        // Sesuaikan foreign key dengan struktur tabel item_requests Anda
        return $this->hasOne(ItemRequest::class, 'nomor_ref_so', 'nomor_so');
        
        // ATAU jika menggunakan nomor_so sebagai foreign key:
        // return $this->hasOne(ItemRequest::class, 'nomor_so', 'nomor_so');
    }
      public function trackings()
    {
        return $this->hasMany(SalesOrderTracking::class);
    }
    
    public function latestTracking()
    {
        return $this->hasOne(SalesOrderTracking::class)->latest();
    }
}
