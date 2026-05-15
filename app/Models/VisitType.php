<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class VisitType extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'visit_type';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama_visit',
        'jenis_visit',
        'slug',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        // Membuat slug random 12 karakter otomatis saat membuat data baru
        static::creating(function ($visitType) {
            $visitType->slug = $visitType->generateRandomSlug();
        });

        // Mengupdate slug jika nama_visit berubah
        static::updating(function ($visitType) {
            if ($visitType->isDirty('nama_visit')) {
                $visitType->slug = $visitType->generateRandomSlug();
            }
        });
    }

    /**
     * Generate random slug with 12 characters.
     *
     * @return string
     */
    public function generateRandomSlug()
    {
        do {
            $slug = Str::random(12);
        } while ($this->slugExists($slug));

        return $slug;
    }

    /**
     * Check if slug exists in database.
     *
     * @param string $slug
     * @param int|null $ignoreId
     * @return bool
     */
    protected function slugExists($slug, $ignoreId = null)
    {
        $query = self::where('slug', $slug);
        
        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }
        
        return $query->exists();
    }

    /**
     * Get distinct jenis visit.
     * METHOD YANG DIBUTUHKAN UNTUK FILTER
     *
     * @return \Illuminate\Support\Collection
     */
    public static function getDistinctJenis()
    {
        return self::select('jenis_visit')
                    ->distinct()
                    ->orderBy('jenis_visit')
                    ->pluck('jenis_visit');
    }

    /**
     * Scope untuk filter berdasarkan jenis visit.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $jenis
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeJenis($query, $jenis)
    {
        return $query->where('jenis_visit', $jenis);
    }

    /**
     * Scope untuk pencarian.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $search
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('nama_visit', 'LIKE', "%{$search}%")
              ->orWhere('jenis_visit', 'LIKE', "%{$search}%");
        });
    }

    /**
     * Find record by slug.
     *
     * @param string $slug
     * @return \App\Models\VisitType|null
     */
    public static function findBySlug($slug)
    {
        return self::where('slug', $slug)->first();
    }

    /**
     * Get record by slug or fail.
     *
     * @param string $slug
     * @return \App\Models\VisitType
     */
    public static function findBySlugOrFail($slug)
    {
        return self::where('slug', $slug)->firstOrFail();
    }
}