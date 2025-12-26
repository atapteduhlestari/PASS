<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\SellingPrice;
use App\Models\Menu;

class SellingPriceDetail extends Model
{
    protected $table = 'trn_selling_price_det';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'selling_price_id',
        'menu_id',
        'hpp_final',
        'margin_percent',
        'margin_value',
        'target_price',
        'harga_setelah_margin',
        'diskon_percent',
        'nilai_diskon',
        'pajak_percent',
        'nilai_pajak',
        'harga_jual_final',
    ];

    // Relasi ke header selling price
    public function sellingPrice()
    {
        return $this->belongsTo(SellingPrice::class, 'selling_price_id');
    }

    // Relasi ke menu
    public function menu()
    {
        return $this->belongsTo(Menu::class, 'menu_id');
    }
}
