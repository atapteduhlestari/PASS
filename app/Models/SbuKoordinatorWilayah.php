<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SbuKoordinatorWilayah extends Model
{
    use HasFactory;

    protected $table = 'sbu_koordinator_wilayah';

    protected $fillable = [
        'sbu_koordinator_id',
        'provinsi_id',
    ];

    protected $casts = [
        'provinsi_id' => 'string',
    ];

    /* ======================
     * RELASI
     * ====================== */

    public function sbuKoordinator()
    {
        return $this->belongsTo(
            SbuKoordinator::class,
            'sbu_koordinator_id',
            'id'
        );
    }

    public function provinsi()
    {
        return $this->belongsTo(
            WilayahIndo::class,
            'provinsi_id',
            'id'
        );
    }
}
