<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\SellingPriceDetail;
use App\Models\ForecastSales;

class SellingPrice extends Model
{
    protected $table = 'trn_selling_price';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'forecast_id',
        'total_produk',
        'total_harga_jual',
        'create_user',
        'create_date',
        'update_user',
        'update_date',
    ];

    // Relasi ke detail harga jual
    public function details(): HasMany
    {
        return $this->hasMany(SellingPriceDetail::class, 'selling_price_id');
    }

    // Relasi ke forecast sales
    public function forecast()
    {
        return $this->belongsTo(TrnForecastSales::class, 'forecast_id');
    }
}
