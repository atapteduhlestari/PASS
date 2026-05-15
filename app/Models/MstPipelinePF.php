<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MstPipelinePF extends Model
{
    use HasFactory;

    protected $table = 'mst_pipeline_pf';

    protected $fillable = [
        'pf_percent',
        'pf_name',
        'order',
        'is_active',
        'description'
    ];

    protected $casts = [
        'pf_percent' => 'integer',
        'order' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Relasi ke MstPipelineAct (One to Many)
     * Satu PF (Probability Factor) bisa digunakan oleh banyak activity
     */
    public function pipelineActs()
    {
        return $this->hasMany(MstPipelineAct::class, 'pf', 'id');
    }

    /**
     * Relasi ke MstPipelineAct yang aktif
     */
    public function activePipelineActs()
    {
        return $this->hasMany(MstPipelineAct::class, 'pf', 'id')->where('is_active', true);
    }

    /**
     * Scope untuk mendapatkan PF yang aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope untuk mengurutkan berdasarkan persentase
     */
    public function scopeOrderByPercent($query)
    {
        return $query->orderBy('pf_percent', 'asc');
    }

    /**
     * Accessor untuk menampilkan nama dengan persentase
     */
    public function getDisplayNameAttribute()
    {
        return $this->pf_name . ' (' . $this->pf_percent . '%)';
    }
}