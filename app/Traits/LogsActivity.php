<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Request;

trait LogsActivity
{
    /**
     * Boot the trait
     */
    protected static function bootLogsActivity()
    {
        // Log saat create data
        static::created(function ($model) {
            $model->logActivity('create', $model->toArray(), null);
        });
        
        // Log saat update data
        static::updated(function ($model) {
            $model->logActivity('update', $model->getChanges(), $model->getOriginal());
        });
        
        // Log saat delete data
        static::deleted(function ($model) {
            $model->logActivity('delete', null, $model->toArray());
        });
    }
    
    /**
     * Log activity ke database
     */
    public function logActivity($action, $newData = null, $oldData = null)
    {
        // Skip jika tidak ada user login
        if (!auth()->check()) {
            return;
        }
        
        try {
            ActivityLog::create([
                'user_id' => auth()->id(),
                'user_name' => auth()->user()->name,
                'user_role' => auth()->user()->role ?? 'unknown',
                'action' => $action,
                'module' => $this->getTable(), // nama tabel: 'products', 'customers', dll  
                'module_id' => $this->id ?? null,  // ← ID data yang diubah
                'slug' => $this->slug ?? null,
                'description' => $this->getActivityDescription($action),
                'ip_address' => Request::ip(),
                'user_agent' => Request::userAgent(),
                'url' => Request::fullUrl(),
                'method' => Request::method(),
                'old_data' => $oldData ? json_encode($oldData) : null,
                'new_data' => $newData ? json_encode($newData) : null,
            ]);
        } catch (\Exception $e) {
            // Silent fail - jangan ganggu proses utama
            \Log::error('Failed to log activity: ' . $e->getMessage());
        }
    }
    
    /**
     * Generate deskripsi aktivitas
     */
    protected function getActivityDescription($action)
    {
        $user = auth()->user();
        $userName = $user->name ?? 'System';
        $moduleName = str_replace('_', ' ', ucfirst($this->getTable()));
        
        return match($action) {
            'create' => "{$userName} menambah data {$moduleName} baru",
            'update' => "{$userName} mengupdate data {$moduleName}",
            'delete' => "{$userName} menghapus data {$moduleName}",
            'view' => "{$userName} melihat detail data {$moduleName}",
            default => "{$userName} melakukan {$action} pada {$moduleName}",
        };
    }
}