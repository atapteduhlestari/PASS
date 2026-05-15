<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Hapus constraint type_doc yang lama
        DB::statement('ALTER TABLE master_type_docs DROP CONSTRAINT IF EXISTS master_type_docs_type_doc_check');
        
        // Hapus constraint type_transaksi yang lama
        DB::statement('ALTER TABLE master_type_docs DROP CONSTRAINT IF EXISTS master_type_docs_type_transaksi_check');
        
        // Buat constraint baru untuk type_doc
        DB::statement("ALTER TABLE master_type_docs ADD CONSTRAINT master_type_docs_type_doc_check CHECK (type_doc IN ('bayar', 'non pembayaran', 'Gambar Project', 'RAB'))");
        
        // Buat constraint baru untuk type_transaksi
        DB::statement("ALTER TABLE master_type_docs ADD CONSTRAINT master_type_docs_type_transaksi_check CHECK (type_transaksi IN ('pipeline', 'SO', 'PR'))");
    }

    public function down(): void
    {
        // Hapus constraint baru
        DB::statement('ALTER TABLE master_type_docs DROP CONSTRAINT IF EXISTS master_type_docs_type_doc_check');
        DB::statement('ALTER TABLE master_type_docs DROP CONSTRAINT IF EXISTS master_type_docs_type_transaksi_check');
        
        // Kembalikan constraint lama
        DB::statement("ALTER TABLE master_type_docs ADD CONSTRAINT master_type_docs_type_doc_check CHECK (type_doc IN ('bayar', 'non pembayaran'))");
        DB::statement("ALTER TABLE master_type_docs ADD CONSTRAINT master_type_docs_type_transaksi_check CHECK (type_transaksi IN ('pipeline', 'SO'))");
    }
};