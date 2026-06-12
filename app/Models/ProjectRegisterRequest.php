<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectRegisterRequest extends Model
{
  use HasFactory;

    protected $table = 'projectreg_request';

    protected $fillable = [
        'projectreg_name',
        'kode_wilayah_id',
        'alamat_proyek',
        'projectreg_type',
        'luas_proyek',
        'estimate_value',
        'estimate_const_start',
        'estimate_const_end',
        'partner_id',
        'sbu_id',
        'status',
        'notes',
        'admin_notes',
        'approved_by',
        'approved_at',
        'rejected_by',
        'rejected_at',
    ];

    protected $casts = [
        'estimate_const_start' => 'date',
        'estimate_const_end' => 'date',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Status constants
    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';

    // Relasi ke partner
    public function partner()
    {
        return $this->belongsTo(Partner::class, 'partner_id');
    }

    // Relasi ke SBU
    public function sbu()
    {
        return $this->belongsTo(SbuKoordinator::class, 'sbu_id');
    }

    // Relasi ke wilayah
    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class, 'kode_wilayah_id', 'id');
    }

    // Relasi ke stakeholder
    public function stakeholders()
    {
        return $this->hasMany(ProjectRegisterShRequest::class, 'projectreg_request_id');
    }

    // Relasi ke user yang approve
    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Relasi ke user yang reject
    public function rejectedBy()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    // Scope untuk status pending
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    // Scope untuk status approved
    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    // Helper cek status
    public function isPending()
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isApproved()
    {
        return $this->status === self::STATUS_APPROVED;
    }
}
