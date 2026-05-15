<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MstPipelineStage extends Model
{
    use HasFactory;

    protected $table = 'mst_pipeline_stage';

    protected $fillable = [
        'stage_percent',
        'stage_name',
        'order',
        'is_active',
        'description'
    ];

    protected $casts = [
        'stage_percent' => 'integer',
        'order' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Relasi ke MstPipelineAct (One to Many)
     * Satu stage bisa memiliki banyak activity
     */
    public function pipelineActs()
    {
        return $this->hasMany(MstPipelineAct::class, 'stage', 'id');
    }

    /**
     * Relasi ke MstPipelineAct yang aktif
     */
    public function activePipelineActs()
    {
        return $this->hasMany(MstPipelineAct::class, 'stage_id', 'id')->where('is_active', true);
    }

    /**
     * Scope untuk mendapatkan stage yang aktif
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
        return $query->orderBy('stage_percent', 'asc');
    }
}