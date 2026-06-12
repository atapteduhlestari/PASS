<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity;  


class CustomerType extends Model
{
    use HasFactory;
        use LogsActivity;  // Gunakan trait

    protected $table = 'customer_types';

    protected $fillable = [
        'category',
        'name',
        'description',
        'kelompok'
    ];
    public function customers()
    {
        return $this->hasMany(Customer::class, 'customer_type_id');
    }
}
