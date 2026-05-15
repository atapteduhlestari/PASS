<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';
    
    protected $fillable = [
        'user_id',
        'user_name',
        'user_role',
        'action',
        'module',
        'module_id',
        'slug',
        'description',
        'ip_address',
        'user_agent',
        'url',
        'method',
        'old_data',
        'new_data',
    ];
    
    protected $casts = [
        'old_data' => 'array',
        'new_data' => 'array',
        'created_at' => 'datetime',
    ];
    
    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    // Scope filters
    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }
    
    public function scopeLastDays($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }
    
    public function scopeByModule($query, $module)
    {
        return $query->where('module', $module);
    }
    
    public function scopeByAction($query, $action)
    {
        return $query->where('action', $action);
    }
    
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
    
    // Helper untuk badge warna
    public function getActionBadgeAttribute()
    {
        return match($this->action) {
            'view' => 'bg-gray-100 text-gray-800',
            'create' => 'bg-green-100 text-green-800',
            'update', 'edit' => 'bg-yellow-100 text-yellow-800',
            'delete', 'destroy' => 'bg-red-100 text-red-800',
            'export', 'print' => 'bg-purple-100 text-purple-800',
            'login' => 'bg-blue-100 text-blue-800',
            'logout' => 'bg-orange-100 text-orange-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}