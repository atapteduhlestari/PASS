<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'total',
        'payment_method',
        'uang_tunai',
        'kembalian',
    ];

    public function items()
    {
        return $this->hasMany(SalesOrderItem::class);
    }
}
