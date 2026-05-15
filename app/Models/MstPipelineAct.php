<?php

namespace App\Models;
use App\Traits\LogsActivity; 


use Illuminate\Database\Eloquent\Model;

class MstPipelineAct extends Model
{
          use LogsActivity;  // Gunakan trait
    protected $table = 'mst_pipeline_act';
    
    protected $fillable = [
        'partner_id',
        'pipeline_id',
        'tanggal_activity',
        'type_visit',
        'subject',
        'result',
        'stage',
        'pf',
        'customer_id',
        'user_activity',
        'projectreg_id'
    ];
    
    protected $casts = [
        'tanggal_activity' => 'date',
    ];
    
    // Relasi ke pipeline
    public function pipeline()
    {
        return $this->belongsTo(MstPipeline::class, 'pipeline_id', 'id');
    }
     public function stageRel()
{
    return $this->belongsTo(MstPipelineStage::class, 'stage', 'id');
}
     public function pFRel()
{
    return $this->belongsTo(MstPipelinePF::class, 'pf', 'id');
}
    // Relasi ke tipe visit
    public function visitType()
    {
        return $this->belongsTo(VisitType::class, 'type_visit', 'id');
    }
    public function customer()
{
    return $this->belongsTo(Customer::class, 'customer_id', 'id');
}
}