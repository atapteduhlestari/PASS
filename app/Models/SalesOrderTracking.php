<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesOrderTracking extends Model
{
    protected $table = 'sales_order_tracking';
    protected $fillable = ['sales_order_id', 'status_so', 'keterangan', 'rencana_tanggal_kirim', 'created_by'];
    
    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class);
    }
    
    public function photos()
    {
        return $this->hasMany(SalesOrderPhoto::class);
    }
}

