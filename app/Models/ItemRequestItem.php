<?php
// app/Models/ItemRequestItem.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Traits\LogsActivity; 


class ItemRequestItem extends Model
{
    use HasFactory;
      use LogsActivity;  // Gunakan trait

    protected $table = 'item_request_items';

    protected $fillable = [
        'item_request_id',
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
    public function itemRequest()
    {
        return $this->belongsTo(ItemRequest::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    /*
    |--------------------------------------------------------------------------
    | AUTO CALCULATE
    |--------------------------------------------------------------------------
    */
    protected static function booted()
    {
        static::saving(function ($model) {
            // Hitung ulang diskon dan jumlah jika ada perubahan
            $gross = $model->qty * $model->harga;

            if ($model->diskon_persen > 0) {
                $model->diskon_nominal = $gross * ($model->diskon_persen / 100);
            }

            $model->diskon_nominal = $model->diskon_nominal ?? 0;

            // Batasi diskon tidak lebih dari gross
            if ($model->diskon_nominal > $gross) {
                $model->diskon_nominal = $gross;
            }

            $model->harga_setelah_diskon = $model->harga - ($model->diskon_nominal / max($model->qty, 1));
            $model->jumlah = $gross - $model->diskon_nominal;

            if ($model->jumlah < 0) {
                $model->jumlah = 0;
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */
    public function getCreatedAtWibAttribute()
    {
        return $this->created_at ? Carbon::parse($this->created_at)->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') : '-';
    }

    public function getUpdatedAtWibAttribute()
    {
        return $this->updated_at ? Carbon::parse($this->updated_at)->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') : '-';
    }
}
