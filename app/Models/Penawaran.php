<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str; // <-- PERBAIKAN: Tambahkan ini!
use App\Traits\LogsActivity; 


class Penawaran extends Model
{
             use LogsActivity;  // Gunakan trait

    protected $table = 'penawaran';
    
    protected $fillable = [
        'no_penawaran',
        'slug',
        'tanggal_penawaran',
        'tipe_penawaran',
        'revisi_penawaran',
        'no_urut_partner',
        'partner_id',
        'no_proyek',
        'nama_proyek',
        'info_proyek',
        'perihal_penawaran',
        'customer_id',
        'sub_total',
        'diskon_header',
        'harga_diskon',
        'ppn',
        'total_harga',
        'catatan',
        'user_create',
        'tgl_create',
        'user_update',
        'tgl_update',
        'kode_wilayah_id',
        'projectreg_id'
    ];
    public function creator()
{
    return $this->belongsTo(User::class, 'user_create', 'id');
}
  public function pipeline()
    {
        return $this->belongsTo(MstPipeline::class, 'no_proyek', 'pipeline_code');
    }
public function wilayah()
{
    return $this->belongsTo(WilayahIndo::class, 'kode_wilayah_id', 'id');
    // Asumsi: tabel wilayah_indo punya kolom 'kode_wilayah' dan 'nama_wilayah'
}
public function updater()
{
    return $this->belongsTo(User::class, 'user_update', 'id');
}
     public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }
    /**
     * Relasi ke detail penawaran
     */
    public function details(): HasMany
    {
        return $this->hasMany(DetailPenawaran::class, 'penawaran_id', 'id');
    }
     public function partner()
    {
        return $this->belongsTo(Partner::class, 'partner_id', 'id');
    }
    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
    
    /**
     * Boot method untuk generate slug otomatis
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($penawaran) {
            // Generate slug dari no_penawaran + random 5 karakter
            $penawaran->slug = static::generateUniqueSlug($penawaran->no_penawaran);
        });
        
        static::updating(function ($penawaran) {
            // Update slug jika no_penawaran berubah
            if ($penawaran->isDirty('no_penawaran')) {
                $penawaran->slug = static::generateUniqueSlug($penawaran->no_penawaran, $penawaran->id);
            }
        });
    }
    
    /**
     * Fungsi untuk generate slug unique
     */
    protected static function generateUniqueSlug($noPenawaran, $ignoreId = null)
    {
        // Bersihkan no_penawaran untuk slug (ganti / dan spasi dengan -)
        $slugBase = Str::slug(str_replace(['/', '\\', ' '], '-', $noPenawaran));
        
        // Generate slug dengan random string
        $slug = $slugBase . '-' . Str::random(5);
        
        // Cek apakah slug sudah ada di database
        $count = 1;
        while (static::where('slug', $slug)->when($ignoreId, function($query) use ($ignoreId) {
            return $query->where('id', '!=', $ignoreId);
        })->exists()) {
            // Jika sudah ada, tambahkan random lagi
            $slug = $slugBase . '-' . Str::random(5) . '-' . $count;
            $count++;
        }
        
        return $slug;
    }
    public function salesOrder()
{
    return $this->hasOne(SalesOrder::class, 'no_penawaran', 'no_penawaran');
}
}