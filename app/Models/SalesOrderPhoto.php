<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesOrderPhoto extends Model
{
    protected $table = 'sales_order_photo';
    protected $fillable = ['sales_order_tracking_id', 'url_foto', 'keterangan_foto'];
    
    public function tracking()
    {
        return $this->belongsTo(SalesOrderTracking::class);
    }
}