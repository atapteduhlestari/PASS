<?php
// app/Models/MstBci.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MstBci extends Model
{
    protected $table = 'mst_bci';
    protected $primaryKey = 'id';
    public $timestamps = false;
    
    protected $fillable = [
        'bci_stage',
        'bci_status',
        'nama_bci',
        'kode_bci',
        'deskripsi',
        'warna',
        'urutan',
        'is_active',
        'user_create',
        'user_update',
        'create_at',
        'update_at'
    ];
    
    protected $casts = [
        'bci_stage' => 'integer',
        'urutan' => 'integer',
        'is_active' => 'boolean',
        'create_at' => 'datetime',
        'update_at' => 'datetime'
    ];
    
    /**
     * Scope untuk data aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
      public function statuses()
    {
        return $this->hasMany(MstBciStatus::class, 'bci_stage_id');
    }
    /**
     * Scope untuk diurutkan berdasarkan stage
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('bci_stage', 'asc');
    }
    
    /**
     * Get win/lose status
     */
    public function isWin()
    {
        return $this->bci_status === 'Win';
    }
    
    public function isLose()
    {
        return $this->bci_status === 'Lose';
    }
}