<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity;  


class DetailPenawaran extends Model
{
    use HasFactory;
     use LogsActivity;  // Gunakan trait


    protected $table = 'penawaran_items';
    
    protected $fillable = [
        'penawaran_id',
        'no_penawaran',         // Menambahkan no_penawaran untuk pengelompokkan
        'produk_id',
        'kode_produk',
        'nama_produk',
        'kategori',
        'tipe_produk',
        'unit',
        'harga',
        'diskon_persen',
        'diskon_nominal',
        'qty',
        'revisi_penawaran',
        'jumlah',
        'harga_setelah_diskon',
        'hpp_produk'
    ];

    protected $casts = [
        'harga_price_list' => 'decimal:2',
        'diskon_produk' => 'decimal:2',
        'qty' => 'integer',
        'total' => 'decimal:2'
    ];

    /**
     * Relasi ke penawaran (berdasarkan ID)
     */
    public function penawaran()
    {
        return $this->belongsTo(Penawaran::class, 'penawaran_id', 'id');
    }

    /**
     * Relasi ke penawaran (berdasarkan no_penawaran)
     * Ini memungkinkan pengelompokkan berdasarkan no_penawaran
     */
    public function penawaranByNo()
    {
        return $this->belongsTo(Penawaran::class, 'no_penawaran', 'no_penawaran');
    }

    /**
     * Relasi ke produk
     */
    public function produk()
    {
        return $this->belongsTo(Product::class, 'produk_id');
    }

    /**
     * Scope untuk filter berdasarkan no_penawaran
     */
    public function scopeByNoPenawaran($query, $noPenawaran)
    {
        return $query->where('no_penawaran', $noPenawaran);
    }

    /**
     * Accessor untuk format rupiah total
     */
    public function getTotalFormattedAttribute()
    {
        return 'Rp ' . number_format($this->total, 0, ',', '.');
    }

    /**
     * Accessor untuk format rupiah harga
     */
    public function getHargaFormattedAttribute()
    {
        return 'Rp ' . number_format($this->harga_price_list, 0, ',', '.');
    }
}