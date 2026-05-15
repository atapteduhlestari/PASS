<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Hapus constraint yang lama
        DB::statement('ALTER TABLE master_type_docs DROP CONSTRAINT IF EXISTS master_type_docs_type_doc_check');
        
        // Buat constraint baru dengan nilai yang diperbolehkan (termasuk Gambar Project dan RAB)
        DB::statement("ALTER TABLE master_type_docs ADD CONSTRAINT master_type_docs_type_doc_check CHECK (type_doc IN ('bayar', 'non pembayaran', 'Gambar Project', 'RAB'))");
    }

    public function down(): void
    {
        // Kembalikan ke constraint semula
        DB::statement('ALTER TABLE master_type_docs DROP CONSTRAINT IF EXISTS master_type_docs_type_doc_check');
        DB::statement("ALTER TABLE master_type_docs ADD CONSTRAINT master_type_docs_type_doc_check CHECK (type_doc IN ('bayar', 'non pembayaran'))");
    }
};