<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectRegisterShRequest extends Model
{
     use HasFactory;

    protected $table = 'projectreg_sh_request';

    protected $fillable = [
        'projectreg_request_id',
        'nama_perusahaan',
        'type',
        'email',
        'alamat',
    ];

    // Type constants
    const TYPE_OWNER = 'owner';
    const TYPE_KONTRAKTOR = 'kontraktor';
    const TYPE_KONSULTAN = 'konsultan';
    const TYPE_SUPPLIER = 'supplier';
    const TYPE_OTHER = 'other';

    // Relasi ke project request
    public function projectRegRequest()
    {
        return $this->belongsTo(ProjectRegRequest::class, 'projectreg_request_id');
    }

    // Helper get type label
    public function getTypeLabelAttribute()
    {
        $labels = [
            self::TYPE_OWNER => 'Owner',
            self::TYPE_KONTRAKTOR => 'Kontraktor',
            self::TYPE_KONSULTAN => 'Konsultan',
            self::TYPE_SUPPLIER => 'Supplier',
            self::TYPE_OTHER => 'Other',
        ];
        return $labels[$this->type] ?? 'Unknown';
    }

    // Helper get type badge color
    public function getTypeBadgeColorAttribute()
    {
        $colors = [
            self::TYPE_OWNER => 'bg-blue-100 text-blue-800',
            self::TYPE_KONTRAKTOR => 'bg-emerald-100 text-emerald-800',
            self::TYPE_KONSULTAN => 'bg-purple-100 text-purple-800',
            self::TYPE_SUPPLIER => 'bg-amber-100 text-amber-800',
            self::TYPE_OTHER => 'bg-gray-100 text-gray-800',
        ];
        return $colors[$this->type] ?? 'bg-gray-100 text-gray-800';
    }
}
