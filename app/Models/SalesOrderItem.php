<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\LogsActivity; 


class SalesOrderItem extends Model
{
    use HasFactory;
      use LogsActivity;  // Gunakan trait


    protected $fillable = [
        'sales_order_id',
        'product_id',
        'kode_produk',
        'nama_produk',
        'kategori',
        'unit',
        'qty',
        'harga',
        'diskon_persen',
        'diskon_nominal',
        'harga_setelah_diskon',
        'jumlah',
        'hpp_produk'
    ];

    protected $casts = [
        'qty' => 'decimal:2',
        'harga' => 'decimal:2',
        'diskon_persen' => 'decimal:2',
        'diskon_nominal' => 'decimal:2',
        'harga_setelah_diskon' => 'decimal:2',
        'jumlah' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /*
    |--------------------------------------------------------------------------
    | AUTO HITUNG DISKON & JUMLAH
    |--------------------------------------------------------------------------
    */

    protected static function booted()
    {
        static::creating(function ($model) {

            if ($model->salesOrder && $model->salesOrder->status === 'terkirim') {
                throw new \Exception('Sales Order sudah terkirim dan tidak bisa ditambah item.');
            }
        });

        static::updating(function ($model) {

            if ($model->salesOrder && $model->salesOrder->status === 'terkirim') {
                throw new \Exception('Sales Order sudah terkirim dan tidak bisa diubah.');
            }
        });

        static::deleting(function ($model) {

            if ($model->salesOrder && $model->salesOrder->status === 'terkirim') {
                throw new \Exception('Sales Order sudah terkirim dan tidak bisa dihapus item.');
            }
        });
        static::saving(function ($model) {

            $gross = $model->qty * $model->harga;

            if ($model->diskon_persen > 0) {
                $model->diskon_nominal = $gross * ($model->diskon_persen / 100);
            }

            $model->diskon_nominal = $model->diskon_nominal ?? 0;

            // 🔥 Batasi diskon tidak boleh lebih dari gross
            if ($model->diskon_nominal > $gross) {
                $model->diskon_nominal = $gross;
            }

            $model->harga_setelah_diskon =
                $model->harga - ($model->diskon_nominal / max($model->qty, 1));

            $model->jumlah = $gross - $model->diskon_nominal;

            if ($model->jumlah < 0) {
                $model->jumlah = 0;
            }
        });

        /*
        |--------------------------------------------------------------------------
        | AUTO UPDATE HEADER
        |--------------------------------------------------------------------------
        */

        static::saved(function ($model) {
            if ($model->salesOrder) {
                $model->salesOrder->recalculateTotal();
            }
        });

        static::deleted(function ($model) {
            if ($model->salesOrder) {
                $model->salesOrder->recalculateTotal();
            }
        });
    }
}