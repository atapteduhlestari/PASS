<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\LogsActivity; 

class MstPipelineSh extends Model
{
    use HasFactory;
     use LogsActivity;  // Gunakan trait
    

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'mst_pipeline_sh';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'pipeline_sh_id';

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
        'cust_id',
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
        'create_at' => 'datetime',
        'update_at' => 'datetime',
    ];

    /**
     * Get the pipeline that owns the stakeholder.
     */
    public function pipeline(): BelongsTo
    {
        return $this->belongsTo(MstPipeline::class, 'pipeline_id', 'pipeline_id');
    }

    /**
     * Get the customer (stakeholder) that owns the pipeline stakeholder.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'cust_id', 'id');
    }

    /**
     * Get the user who created the stakeholder.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_create', 'id');
    }

    /**
     * Get the user who last updated the stakeholder.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_update', 'id');
    }
}