<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'partner_id',
        'sbu_koordinator_id',
        'project_name',
        'client_name',
        'category',
        'type',
        'email',
        'phone',
        'address',
        'latitude',
        'longitude',
        'maps_address',
    ];

    public function partner()
    {
        return $this->belongsTo(Partner::class, 'partner_id');
    }

    public function sbuKoordinator()
    {
        return $this->belongsTo(SbuKoordinator::class, 'sbu_koordinator_id');
    }
}
