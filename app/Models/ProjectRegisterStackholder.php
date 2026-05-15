<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use App\Traits\LogsActivity; 


class ProjectRegisterStackholder extends Model
{
    use HasFactory;
      use LogsActivity;  // Gunakan trait

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'mst_projectreg_sh';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'projectreg_id',
        'customers_id',
        'send_status',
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
     * Get the project register that owns the stakeholder.
     */
    public function projectRegister(): BelongsTo
    {
        return $this->belongsTo(ProjectRegister::class, 'projectreg_id', 'id');
    }

    /**
     * Get the customer that owns the stakeholder.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customers_id', 'id');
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
     * Scope a query to only include sent status.
     */
    public function scopeSent($query)
    {
        return $query->where('send_status', 'S');
    }

    /**
     * Scope a query to only include not sent status.
     */
    public function scopeNotSent($query)
    {
        return $query->where('send_status', 'N');
    }

    /**
     * Check if status is sent.
     */
    public function isSent(): bool
    {
        return $this->send_status === 'S';
    }

    /**
     * Check if status is not sent.
     */
    public function isNotSent(): bool
    {
        return $this->send_status === 'N';
    }

    /**
     * Get send status label.
     */
    public function getSendStatusLabelAttribute(): string
    {
        return match($this->send_status) {
            'S' => 'Terkirim',
            'N' => 'Belum Terkirim',
            default => 'Unknown'
        };
    }

    /**
     * Get send status badge class.
     */
    public function getSendStatusBadgeAttribute(): string
    {
        return match($this->send_status) {
            'S' => 'bg-green-100 text-green-800',
            'N' => 'bg-yellow-100 text-yellow-800',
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
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        // Set user_date (created by) and user_update (updated by) when creating
        static::creating(function ($model) {
            $model->user_date = Auth::id(); // ID user yang login
            $model->user_update = Auth::id(); // ID user yang login
        });

        // Update user_update (updated by) when updating
        static::updating(function ($model) {
            $model->user_update = Auth::id(); // ID user yang login
        });
    }
}