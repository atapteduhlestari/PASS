<?php

namespace App\Models;
use App\Traits\LogsActivity; 


use Illuminate\Database\Eloquent\Model;


class MasterKeanggotaan extends Model
{
          use LogsActivity;  // Gunakan trait


    protected $table = 'master_keanggotaan';

    protected $fillable = [
        'kode',
        'nama',
        'deskripsi',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
