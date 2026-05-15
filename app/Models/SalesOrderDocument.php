<?php
// app/Models/SalesOrderDocument.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Traits\LogsActivity; 


class SalesOrderDocument extends Model
{
    use HasFactory;
      use LogsActivity;  // Gunakan trait


    protected $fillable = [
        'sales_order_id',
        'type_doc_id',
        'upload_document',
        'user_create',
        'user_update',
        'catatan'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */
    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class);
    }

    public function typeDoc()
    {
        return $this->belongsTo(MasterTypeDoc::class, 'type_doc_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'user_create');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'user_update');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */
    public function getUploadDocumentUrlAttribute()
    {
        return $this->upload_document ? asset('storage/' . $this->upload_document) : null;
    }

    public function getCreatedAtWibAttribute()
    {
        return $this->created_at ? Carbon::parse($this->created_at)->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') : '-';
    }

    public function getUpdatedAtWibAttribute()
    {
        return $this->updated_at ? Carbon::parse($this->updated_at)->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') : '-';
    }

    /*
    |--------------------------------------------------------------------------
    | BOOTED
    |--------------------------------------------------------------------------
    */
    protected static function booted()
    {
        static::creating(function ($model) {
            if (auth()->check()) {
                $model->user_create = auth()->id();
            }
        });

        static::updating(function ($model) {
            if (auth()->check()) {
                $model->user_update = auth()->id();
            }
        });
    }
}