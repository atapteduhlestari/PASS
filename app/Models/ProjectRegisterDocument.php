<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Traits\LogsActivity; 


class ProjectRegisterDocument extends Model
{
    use HasFactory;
      use LogsActivity;  // Gunakan trait

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'mst_projectreg_doc';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'projectreg_id',
        'type_doc_id',
        'nama_document',
        'catatan',
        'upload_document',
        'user_date',
        'user_update'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'user_date' => 'integer',
        'user_update' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Allowed file extensions.
     */
    const ALLOWED_EXTENSIONS = ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'docx', 'xlsx'];

    /**
     * Allowed mime types.
     */
    const ALLOWED_MIME_TYPES = [
        'application/pdf',
        'image/jpeg',
        'image/jpg',
        'image/png',
        'image/gif',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document', // docx
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' // xlsx
    ];

    /**
     * Get the project register that owns the document.
     */
    public function projectRegister(): BelongsTo
    {
        return $this->belongsTo(ProjectRegister::class, 'projectreg_id', 'id');
    }

    /**
     * Get the document type that owns the document.
     */
    public function documentType(): BelongsTo
    {
        return $this->belongsTo(MasterTypeDoc::class, 'type_doc_id', 'id');
    }

    /**
     * Get the user who created the record.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_date', 'id');
    }

    /**
     * Get the user who last updated the record.
     */
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_update', 'id');
    }

    /**
     * Get document URL.
     */
    public function getDocumentUrlAttribute(): string
    {
        return Storage::url($this->upload_document);
    }

    /**
     * Get document name without path.
     */
    public function getDocumentNameAttribute(): string
    {
        return basename($this->upload_document);
    }

    /**
     * Get document extension.
     */
    public function getDocumentExtensionAttribute(): string
    {
        return strtolower(pathinfo($this->upload_document, PATHINFO_EXTENSION));
    }

    /**
     * Get document size formatted.
     */
    public function getDocumentSizeAttribute(): string
    {
        if ($this->documentExists()) {
            $bytes = Storage::size($this->upload_document);
            $units = ['B', 'KB', 'MB', 'GB'];
            
            for ($i = 0; $bytes > 1024; $i++) {
                $bytes /= 1024;
            }
            
            return round($bytes, 2) . ' ' . $units[$i];
        }
        
        return '0 B';
    }

    /**
     * Check if document exists.
     */
    public function documentExists(): bool
    {
        return Storage::exists($this->upload_document);
    }

    /**
     * Check if file extension is allowed.
     */
    public function isExtensionAllowed(): bool
    {
        return in_array($this->document_extension, self::ALLOWED_EXTENSIONS);
    }

    /**
     * Get document type category.
     */
    public function getDocumentTypeCategoryAttribute(): string
    {
        $ext = $this->document_extension;
        
        if (in_array($ext, ['pdf'])) {
            return 'PDF';
        } elseif (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
            return 'Image';
        } elseif (in_array($ext, ['docx'])) {
            return 'Word Document';
        } elseif (in_array($ext, ['xlsx'])) {
            return 'Excel Spreadsheet';
        }
        
        return 'Unknown';
    }

    /**
     * Get document icon class based on extension.
     */
    public function getDocumentIconAttribute(): string
    {
        $extension = $this->document_extension;
        
        return match($extension) {
            'pdf' => 'fas fa-file-pdf text-red-500',
            'docx' => 'fas fa-file-word text-blue-500',
            'xlsx' => 'fas fa-file-excel text-green-500',
            'jpg', 'jpeg', 'png', 'gif' => 'fas fa-file-image text-purple-500',
            default => 'fas fa-file text-gray-500'
        };
    }

    /**
     * Get document badge color based on type.
     */
    public function getDocumentBadgeAttribute(): string
    {
        $extension = $this->document_extension;
        
        return match($extension) {
            'pdf' => 'bg-red-100 text-red-800',
            'docx' => 'bg-blue-100 text-blue-800',
            'xlsx' => 'bg-green-100 text-green-800',
            'jpg', 'jpeg', 'png', 'gif' => 'bg-purple-100 text-purple-800',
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
     * Validate file extension.
     */
    public static function validateExtension($file): bool
    {
        $extension = strtolower($file->getClientOriginalExtension());
        return in_array($extension, self::ALLOWED_EXTENSIONS);
    }

    /**
     * Validate mime type.
     */
    public static function validateMime($file): bool
    {
        $mime = $file->getMimeType();
        return in_array($mime, self::ALLOWED_MIME_TYPES);
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        // Set user_date (created by) and user_update (updated by) when creating
        static::creating(function ($model) {
            $model->user_date = Auth::id();
            $model->user_update = Auth::id();
        });

        // Update user_update (updated by) when updating
        static::updating(function ($model) {
            $model->user_update = Auth::id();
        });

        // Delete file when model is deleted
        static::deleted(function ($model) {
            if ($model->upload_document && Storage::exists($model->upload_document)) {
                Storage::delete($model->upload_document);
            }
        });
    }
}