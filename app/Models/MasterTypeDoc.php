<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class MasterTypeDoc extends Model
{
    protected $table = 'master_type_docs';

    protected $fillable = [
        'slug',
        'type_doc',
        'type_transaksi',
        'nama'
    ];

    /**
     * Auto generate slug
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->slug = Str::slug($model->nama);
        });

        static::updating(function ($model) {
            $model->slug = Str::slug($model->nama);
        });
    }
    public function salesOrderDocuments()
    {
        return $this->hasMany(SalesOrderDocument::class, 'type_doc_id');
    }
    /**
     * Route key pakai slug
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }
}
