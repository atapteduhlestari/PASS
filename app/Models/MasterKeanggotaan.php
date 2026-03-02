<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class MasterKeanggotaan extends Model
{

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
