<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\LogsActivity; 

class MstPipelineDoc extends Model
{
    use HasFactory;
          use LogsActivity;  // Gunakan trait

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'mst_pipeline_doc';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'pipeline_doc_id';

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
        'type_doc_id',
        'upload_document',
        'catatan',
        'user_create',
        'user_update',
        'create_at',
        'update_at',
        'projectreg_id'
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
     * Get the pipeline that owns the document.
     */
    public function pipeline(): BelongsTo
    {
        return $this->belongsTo(MstPipeline::class, 'pipeline_id', 'pipeline_id');
    }

    /**
     * Get the document type that owns the document.
     * Jika ada tabel mst_document_types
     */
    public function documentType(): BelongsTo
    {
        return $this->belongsTo(MasterTypeDoc::class, 'type_doc_id', 'id');
    }

    /**
     * Get the user who created the document.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_create', 'id');
    }

    /**
     * Get the user who last updated the document.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_update', 'id');
    }

    /**
     * Get the full path of the uploaded document.
     */
    public function getDocumentUrlAttribute()
    {
        if ($this->upload_document) {
            return asset('storage/' . $this->upload_document);
        }
        return null;
    }

    /**
     * Get the file name from the path.
     */
    public function getFileNameAttribute()
    {
        if ($this->upload_document) {
            return basename($this->upload_document);
        }
        return null;
    }
} 