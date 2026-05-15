<?php
// app/Helpers/ProjectHelper.php

namespace App\Helpers;

use App\Models\ProjectRegister;

class ProjectRegHelper
{
    public static function generateProjectCode()
    {
        // Ambil project terakhir berdasarkan projecreg_code (bukan NULL)
        $lastProject = ProjectRegister::whereNotNull('projectreg_code')  // Hanya ambil yang tidak NULL
                        ->where('projectreg_code', 'like', 'PR-%')
                        ->orderBy('projectreg_code', 'desc')
                        ->first();
        
        // CEK DI LOG UNTUK DEBUG
        \Log::info('Generate Project Code - Last Project:', [
            'found' => $lastProject ? 'Yes' : 'No',
            'last_code' => $lastProject ? $lastProject->projectreg_code : 'none'
        ]);
        
        if ($lastProject && $lastProject->projectreg_code) {
            // Extract angka dari kode terakhir (PR-0001 -> 1)
            $lastNumber = intval(substr($lastProject->projectreg_code, 3));
            $newNumber = $lastNumber + 1;
        } else {
            // Jika belum ada project dengan kode, mulai dari 1
            $newNumber = 1;
            
            // CEK JUMLAH PROJECT YANG ADA
            $totalProjects = ProjectRegister::count();
            \Log::info('No existing project codes. Total projects in DB: ' . $totalProjects);
        }
        
        // Format dengan leading zeros (PR-0001)
        $newCode = 'PR-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
        
        \Log::info('Generated new code: ' . $newCode);
        
        return $newCode;
    }
    
    // ALTERNATIF: Generate berdasarkan ID jika kode kosong
    public static function generateProjectCodeFromId()
    {
        // Ambil project terakhir berdasarkan ID (auto increment)
        $lastProject = ProjectRegister::orderBy('id', 'desc')->first();
        
        if ($lastProject) {
            // Gunakan ID sebagai basis nomor
            $newNumber = $lastProject->id + 1;
        } else {
            $newNumber = 1;
        }
        
        return 'PR-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }
}