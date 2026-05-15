<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MasterTypeDoc extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'master_type_docs';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'slug',
        'type_doc',
        'type_transaksi',
        'nama'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'type_doc' => 'string',
        'type_transaksi' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Constants for type_doc enum values
     */
    const TYPE_DOC_BAYAR = 'bayar';
    const TYPE_DOC_NON_PEMBAYARAN = 'non pembayaran';

    /**
     * Constants for type_transaksi enum values
     */
    const TYPE_TRANSAKSI_PIPELINE = 'pipeline';
    const TYPE_TRANSAKSI_SO = 'SO';

    /**
     * Get all available type_doc options.
     */
    public static function getTypeDocOptions(): array
    {
        return [
            self::TYPE_DOC_BAYAR => 'Bayar',
            self::TYPE_DOC_NON_PEMBAYARAN => 'Non Pembayaran'
        ];
    }

    /**
     * Get all available type_transaksi options.
     */
    public static function getTypeTransaksiOptions(): array
    {
        return [
            self::TYPE_TRANSAKSI_PIPELINE => 'Pipeline',
            self::TYPE_TRANSAKSI_SO => 'Sales Order (SO)'
        ];
    }

    /**
     * Get the project register documents for this type.
     */
    public function projectRegisterDocs(): HasMany
    {
        return $this->hasMany(ProjectRegisterDoc::class, 'type_doc_id', 'id');
    }

    /**
     * Scope a query to only include bayar type documents.
     */
    public function scopeBayar($query)
    {
        return $query->where('type_doc', self::TYPE_DOC_BAYAR);
    }

    /**
     * Scope a query to only include non pembayaran type documents.
     */
    public function scopeNonPembayaran($query)
    {
        return $query->where('type_doc', self::TYPE_DOC_NON_PEMBAYARAN);
    }

    /**
     * Scope a query to only include pipeline transaction type.
     */
    public function scopePipeline($query)
    {
        return $query->where('type_transaksi', self::TYPE_TRANSAKSI_PIPELINE);
    }

    /**
     * Scope a query to only include SO transaction type.
     */
    public function scopeSO($query)
    {
        return $query->where('type_transaksi', self::TYPE_TRANSAKSI_SO);
    }

    /**
     * Get the type_doc label attribute.
     */
    public function getTypeDocLabelAttribute(): string
    {
        return match($this->type_doc) {
            self::TYPE_DOC_BAYAR => 'Bayar',
            self::TYPE_DOC_NON_PEMBAYARAN => 'Non Pembayaran',
            default => $this->type_doc
        };
    }

    /**
     * Get the type_transaksi label attribute.
     */
    public function getTypeTransaksiLabelAttribute(): string
    {
        return match($this->type_transaksi) {
            self::TYPE_TRANSAKSI_PIPELINE => 'Pipeline',
            self::TYPE_TRANSAKSI_SO => 'Sales Order (SO)',
            default => $this->type_transaksi
        };
    }

    /**
     * Get the type_doc badge class attribute.
     */
    public function getTypeDocBadgeAttribute(): string
    {
        return match($this->type_doc) {
            self::TYPE_DOC_BAYAR => 'bg-green-100 text-green-800',
            self::TYPE_DOC_NON_PEMBAYARAN => 'bg-blue-100 text-blue-800',
            default => 'bg-gray-100 text-gray-800'
        };
    }

    /**
     * Get the type_transaksi badge class attribute.
     */
    public function getTypeTransaksiBadgeAttribute(): string
    {
        return match($this->type_transaksi) {
            self::TYPE_TRANSAKSI_PIPELINE => 'bg-purple-100 text-purple-800',
            self::TYPE_TRANSAKSI_SO => 'bg-yellow-100 text-yellow-800',
            default => 'bg-gray-100 text-gray-800'
        };
    }

    /**
     * Generate slug from nama.
     */
    protected static function boot()
    {
        parent::boot();

        // Auto-generate slug from nama if not provided
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = \Str::slug($model->nama);
            }
        });

        // Update slug when nama changes
        static::updating(function ($model) {
            if ($model->isDirty('nama')) {
                $model->slug = \Str::slug($model->nama);
            }
        });
    }
}