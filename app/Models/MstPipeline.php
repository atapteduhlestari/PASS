<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\LogsActivity; 


class MstPipeline extends Model
{
    use HasFactory;
          use LogsActivity;  // Gunakan trait


    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'mst_pipeline';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'pipeline_id';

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
     * Karena kita menggunakan create_at dan update_at manual (bukan default Laravel)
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
        'pipeline_name',
        'pipeline_code',
        'pipeline_status',
        'cust_id',
        'projectreg_id',
        'projectreg_name',
        'projectreg_type',
        'bci_id',
        'bci_stage_id',
        'bci_status_id',
        'catatan',
        'alamat_proyek',
        'kode_wilayah_id',
        'partner_type',
        'suggested_product',
        'estimate_value',
        'estimate_const_start',
        'estimate_const_end',
        'collaboration',
        'slug',
        'subtotal',
        'diskon',
        'total_setelah_diskon',
        'ppn_persen',
        'jumlah',
        'partner_id',
        'user_create',
        'user_update',
        'create_at',
        'update_at',
        'luas_proyek',
        'due_date_proyek',
        'pipeline_stage',
        'pipeline_pf'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'estimate_value' => 'float',
        'estimate_const_start' => 'date',
        'estimate_const_end' => 'date',
        'subtotal' => 'decimal:2',
        'diskon' => 'decimal:2',
        'total_setelah_diskon' => 'decimal:2',
        'ppn_persen' => 'decimal:2',
        'create_at' => 'datetime',
        'update_at' => 'datetime',
    ];

public function projectRegister()
{
    return $this->belongsTo(ProjectRegister::class, 'projectreg_id', 'id');
    // atau jika tabel project register berbeda, sesuaikan:
    // return $this->belongsTo(MstProjectreg::class, 'projectreg_id', 'id');
}
    /**
     * Get the customer that owns the pipeline.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'cust_id', 'id');
    }

     public function activities()
    {
        return $this->hasMany(MstPipelineAct::class, 'pipeline_id', 'pipeline_id');
    }

    /**
     * Get the wilayah that owns the pipeline.
     */
    public function wilayah(): BelongsTo
    {
        return $this->belongsTo(WilayahIndo::class, 'kode_wilayah_id', 'id');
    }

    /**
     * Get the items for the pipeline.
     */
    public function items(): HasMany
    {
        return $this->hasMany(MstPipelineItems::class, 'pipeline_id', 'pipeline_id');
    }

    /**
     * Get the stakeholders for the pipeline.
     */
    public function stakeholders(): HasMany
    {
        return $this->hasMany(MstPipelineSh::class, 'pipeline_id', 'pipeline_id');
    }

    /**
     * Get the documents for the pipeline.
     */
    public function documents(): HasMany
    {
        return $this->hasMany(MstPipelineDoc::class, 'pipeline_id', 'pipeline_id');
    }
    public function salesOrders()
{
    // Sesuaikan foreign key dengan struktur database
    return $this->hasMany(SalesOrder::class, 'nomor_proyek', 'pipeline_code');
}
    public function bci()
{
    return $this->belongsTo(MstBci::class, 'bci_stage_id', 'id');
}

    /**
     * Get the user who created the pipeline.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_create', 'id');
    }

    /**
     * Get the user who last updated the pipeline.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_update', 'id');
    }
public function partner()
{
    return $this->belongsTo(Partner::class, 'partner_id', 'id');
}
    /**
     * Scope a query to filter by collaboration.
     */
    public function scopeCollaboration($query, $value)
    {
        if ($value) {
            return $query->where('collaboration', $value);
        }
        return $query;
    }

    /**
     * Scope a query to filter by wilayah.
     */
    public function scopeWilayah($query, $wilayahId)
    {
        if ($wilayahId) {
            return $query->where('kode_wilayah_id', $wilayahId);
        }
        return $query;
    }

    /**
     * Scope a query to search by pipeline name or project reg name.
     */
    public function scopeSearch($query, $search)
    {
        if ($search) {
            return $query->where(function($q) use ($search) {
                $q->where('pipeline_name', 'like', "%{$search}%")
                  ->orWhere('projectreg_name', 'like', "%{$search}%")
                  ->orWhere('pipeline_code', 'like', "%{$search}%");
            });
        }
        return $query;
    }

    /**
     * Scope a query to filter by date update.
     */
    public function scopeTanggalUpdate($query, $date)
    {
        if ($date) {
            return $query->whereDate('update_at', $date);
        }
        return $query;
    }

    /**
     * Generate slug from pipeline name.
     */
    public static function generateSlug($name)
    {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
        $count = static::whereRaw("slug RLIKE '^{$slug}(-[0-9]+)?$'")->count();
        return $count ? "{$slug}-{$count}" : $slug;
    }

    public static function isPipelineExists($customerId, $projectId)
{
    return self::where('cust_id', $customerId)
        ->where('projectreg_id', $projectId)
        ->exists();
}

public static function getExistingPipeline($customerId, $projectId)
{
    return self::where('cust_id', $customerId)
        ->where('projectreg_id', $projectId)
        ->first();
}
public function penawaranProyek()
{
    return $this->hasOne(Penawaran::class, 'no_proyek', 'pipeline_code');
}
protected static function booted()
{
    static::creating(function ($model) {
        
        // Set default pipeline_stage dan pipeline_pf
        if (empty($model->pipeline_stage)) {
            $model->pipeline_stage = 2; // default stage = 2
        }
        if (empty($model->pipeline_pf)) {
            $model->pipeline_pf = 1; // default PF = 1
        }
    });
}
// Relasi ke Pipeline Stage
public function pipelineStage()
{
    return $this->belongsTo(MstPipelineStage::class, 'pipeline_stage', 'id');
}

// Relasi ke Pipeline PF
public function pipelinePf()
{
    return $this->belongsTo(MstPipelinePF::class, 'pipeline_pf', 'id');
}

public function itemRequests()
{
    return $this->hasMany(ItemRequest::class, 'nomor_proyek', 'pipeline_code');
}
}