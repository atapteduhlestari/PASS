<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Sbu extends Model
{
    protected $table = 'sbus';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'nama_sbu',
        'nama_direktur',
        'alamat',
        'no_hp',
        'provinsi_id',
        'kabupaten_id',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            $model->id = (string) Str::uuid();
        });
    }

    public function provinsi()
    {
        return $this->belongsTo(WilayahIndo::class, 'provinsi_id');
    }

    public function kabupaten()
    {
        return $this->belongsTo(WilayahIndo::class, 'kabupaten_id');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'sbu_id');
    }
}
