<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MstPipelineItems extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'mst_pipeline_items';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'pipeline_prod_id';

    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = true;

    /**
     * The data type of the primary key.
     *
     * @var string
     */
    protected $keyType = 'int';

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'pipeline_id',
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
        'hpp',
        'user_create',
        'user_update',
        'create_at',
        'update_at'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'qty' => 'decimal:2',
        'harga' => 'decimal:2',
        'diskon_persen' => 'decimal:2',
        'diskon_nominal' => 'decimal:2',
        'harga_setelah_diskon' => 'decimal:2',
        'jumlah' => 'decimal:2',
        'par_hpp' => 'decimal:2',
        'create_at' => 'datetime',
        'update_at' => 'datetime',
    ];

    /**
     * Get the pipeline that owns the item.
     */
    public function pipeline(): BelongsTo
    {
        return $this->belongsTo(MstPipeline::class, 'pipeline_id', 'pipeline_id');
    }

    /**
     * Get the product that owns the item.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    /**
     * Get the user who created the item.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_create', 'id');
    }

    /**
     * Get the user who last updated the item.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_update', 'id');
    }

    /**
     * Calculate harga setelah diskon.
     */
    public function calculateHargaSetelahDiskon()
    {
        if ($this->diskon_persen > 0) {
            return $this->harga - ($this->harga * $this->diskon_persen / 100);
        } elseif ($this->diskon_nominal > 0 && $this->qty > 0) {
            $diskonPerUnit = $this->diskon_nominal / $this->qty;
            return $this->harga - $diskonPerUnit;
        }
        return $this->harga;
    }

    /**
     * Calculate jumlah (total harga setelah diskon).
     */
    public function calculateJumlah()
    {
        $hargaSetelahDiskon = $this->calculateHargaSetelahDiskon();
        return $hargaSetelahDiskon * $this->qty;
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($item) {
            $item->harga_setelah_diskon = $item->calculateHargaSetelahDiskon();
            $item->jumlah = $item->calculateJumlah();
        });

        static::updating(function ($item) {
            $item->harga_setelah_diskon = $item->calculateHargaSetelahDiskon();
            $item->jumlah = $item->calculateJumlah();
        });
    }
}