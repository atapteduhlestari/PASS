<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MstBciStatus extends Model
{
    use HasFactory;

    protected $table = 'mst_bci_status';
    
    protected $fillable = [
        'bci_stage_id',
        'bci_status_name',
        'description',
        'order',
        'is_active'
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer'
    ];
    
    /**
     * Relasi ke tabel mst_bci (BCI Stage)
     */
    public function bciStage()
    {
        return $this->belongsTo(MstBci::class, 'bci_stage_id');
    }
    
    /**
     * Scope untuk mendapatkan status yang aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    
    /**
     * Scope untuk mengurutkan berdasarkan order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }
}