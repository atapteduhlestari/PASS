<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity; 

class Product extends Model
{
    use HasFactory;
             use LogsActivity;  // Gunakan trait


    protected $table = 'products';

    protected $fillable = [
        'kode_produk',
        'kategori_id',
        'tipe_produk',
        'parameter_produk_id',
        'nama_produk',
        'input_satuan',
        'unit_id',
        'harga_price_list',
        'harga_pokok_pembelian',
        'photo_produk',
        'spesifikasi_produk',
        'deskripsi_produk',
        'slug'
    ];

    protected $casts = [
        'harga_price_list' => 'decimal:2',
        'harga_pokok_pembelian' => 'decimal:2',
    ];

    /**
     * Relasi ke tabel categories
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'kategori_id', 'id');
    }

    public function categories()
{
    return $this->belongsToMany(Category::class, 'product_categories');
}

    /**
     * Relasi ke tabel mst_unit
     */
    public function unitData()
    {
        return $this->belongsTo(Unit::class, 'unit_id', 'unit_id');
    }

    public function parameterProduk()
    {
        return $this->belongsTo(ParameterProduk::class, 'tipe_produk', 'jenis_produk');
    }

    /**
     * Relasi MANY-TO-MANY ke produk lain (aksesoris & services)
     * melalui tabel product_accessories
     */
    public function accessories()
    {
        return $this->belongsToMany(
            Product::class,
            'product_accessories',
            'product_id',
            'accessory_id'
        )->withTimestamps();
    }

    /**
     * Kebalikan relasi (jika produk ini dipakai sebagai aksesoris oleh produk lain)
     */
    public function usedByMainProducts()
    {
        return $this->belongsToMany(
            Product::class,
            'product_accessories',
            'accessory_id',
            'product_id'
        )->withTimestamps();
    }

    /**
     * Relasi ke tabel foto detail
     */
    public function photos()
    {
        return $this->hasMany(ProductPhotoDetail::class, 'product_id');
    }

    /**
     * Foto utama (helper)
     */
    public function mainPhoto()
    {
        return $this->photo_produk;
    }

    /**
     * Scope untuk filter tipe produk
     */
    public function scopeMain($query)
    {
        return $query->where('tipe_produk', 'main');
    }

    public function scopeAccessories($query)
    {
        return $query->where('tipe_produk', 'aksesoris');
    }

    public function scopeServices($query)
    {
        return $query->where('tipe_produk', 'services');
    }
    public function salesOrderItems()
    {
        return $this->hasMany(SalesOrderItem::class);
    }
     public function getRouteKeyName()
    {
        return 'slug';
    }
}
