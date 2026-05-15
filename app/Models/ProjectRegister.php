<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use App\Traits\LogsActivity; 

class ProjectRegister extends Model
{
    use HasFactory;
      use LogsActivity;  // Gunakan trait

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'mst_projectreg';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'projectreg_name',
        'projectreg_type',
        'bci_id',
        'bci_stage_id',
        'bci_status_id',
        'catatan',
        'alamat_proyek',
        'partner_wilayah_id',
        'kode_wilayah_id',
        'suggested_product',
        'estimate_value',
        'estimate_const_start',
        'estimate_const_end',
        'collaboration',
        'slug',
        'user_date',
        'user_update',
        'luas_proyek',
         'projectreg_code', // TAMBAHKAN INI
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
        'user_date' => 'integer',
        'user_update' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        // Automatically generate random slug when creating
        static::creating(function ($project) {
            if (empty($project->slug)) {
                do {
                    // Generate random string 12 karakter
                    $slug = Str::random(12);
                } while (static::where('slug', $slug)->exists());
                
                $project->slug = $slug;
            }
        });

        // Optional: regenerate slug jika nama project berubah (opsional)
        // static::updating(function ($project) {
        //     if ($project->isDirty('projectreg_name') && empty($project->slug)) {
        //         do {
        //             $slug = Str::random(12);
        //         } while (static::where('slug', $slug)->where('id', '!=', $project->id)->exists());
        //         
        //         $project->slug = $slug;
        //     }
        // });
    }

    /**
     * Get the wilayah that owns the project.
     */
    public function wilayah(): BelongsTo
    {
        return $this->belongsTo(WilayahIndo::class, 'kode_wilayah_id', 'id');
    }
    // app/Models/ProjectRegister.php
public function partnerWilayah()
{
    return $this->belongsTo(Partner::class, 'partner_wilayah_id');
}

    public function bci()
{
    return $this->belongsTo(MstBci::class, 'bci_stage_id', 'id');
}
public function bciStatus()
{
    return $this->belongsTo(MstBciStatus::class, 'bci_status_id','id');
}


    /**
     * Get the user who created the project.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_date', 'id');
    }

    /**
     * Get the user who last updated the project.
     */
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_update', 'id');
    }

    /**
     * Get the stakeholders for the project.
     */
    public function stakeholders()
    {
        return $this->hasMany(ProjectRegisterStackholder::class, 'projectreg_id', 'id');
    }


    /**
     * Get the documents for the project.
     */
    public function documents()
    {
        return $this->hasMany(ProjectRegisterDocument::class, 'projectreg_id', 'id');
    }

    // =================== HELPER METHODS ===================

    /**
     * Check if project is collaboration.
     */
    public function isCollaboration(): bool
    {
        return $this->collaboration === 'Y';
    }

    /**
     * Get project type text.
     */
    public function getProjectTypeText(): string
    {
        return match($this->projectreg_type) {
            'B' => 'BCI Asia',
            'O' => 'Other',
            default => 'Unknown'
        };
    }

    /**
     * Get collaboration status text.
     */
   // Di model ProjectRegister, tambahkan accessor
public function getCollaborationTextAttribute(): string
{
    return match($this->collaboration) {
        'C' => 'Kolaborasi',
        'N' => 'Tidak',
        'P' => 'Proses',
        default => 'Unknown'
    };
}

public function getCollaborationBadgeAttribute(): string
{
    return match($this->collaboration) {
        'C' => 'bg-green-100 text-green-800',
        'N' => 'bg-red-100 text-red-800',
        'P' => 'bg-yellow-100 text-yellow-800',
        default => 'bg-gray-100 text-gray-800'
    };
}

    /**
     * Get created by user name.
     */
    public function getCreatedByNameAttribute(): string
    {
        return $this->createdBy?->name ?? 'System';
    }

    /**
     * Get updated by user name.
     */
    public function getUpdatedByNameAttribute(): string
    {
        return $this->updatedBy?->name ?? 'System';
    }

    /**
     * Get formatted estimate value.
     */
    public function getFormattedEstimateValueAttribute(): string
    {
        return $this->estimate_value ? 'Rp ' . number_format($this->estimate_value, 0, ',', '.') : '-';
    }

    // =================== SCOPES ===================

    /**
     * Scope by project type.
     */
    public function scopeByType($query, $type)
    {
        return $query->where('projectreg_type', $type);
    }

    /**
     * Scope by BCI stage.
     */
    public function scopeByBciStage($query, $stageId)
    {
        return $query->where('bci_stage_id', $stageId);
    }

    /**
     * Scope by BCI status.
     */
    public function scopeByBciStatus($query, $statusId)
    {
        return $query->where('bci_status_id', $statusId);
    }

    /**
     * Scope by wilayah.
     */
    public function scopeByWilayah($query, $wilayahId)
    {
        return $query->where('kode_wilayah_id', $wilayahId);
    }

    /**
     * Scope by collaboration status.
     */
    public function scopeByCollaboration($query, $status)
    {
        return $query->where('collaboration', $status);
    }

    /**
     * Scope to get only main projects.
     */
    public function scopeMainProjects($query)
    {
        return $query->where('projectreg_type', 'B');
    }

    /**
     * Scope to get only other projects.
     */
    public function scopeOtherProjects($query)
    {
        return $query->where('projectreg_type', 'O');
    }
    // Di model ProjectRegisterDoc, tambahkan accessor
public function getDocumentNameAttribute()
{
    return basename($this->upload_document);
}

public function getFileSizeAttribute()
{
    if ($this->upload_document && Storage::exists($this->upload_document)) {
        $bytes = Storage::size($this->upload_document);
        $units = ['B', 'KB', 'MB', 'GB'];
        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }
        return round($bytes, 2) . ' ' . $units[$i];
    }
    return '-';
}
}