<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mst_pipeline_doc', function (Blueprint $table) {
            $table->id('pipeline_doc_id'); // SERIAL sebagai primary key
            
            // Foreign Keys
            $table->unsignedBigInteger('pipeline_id');
            $table->unsignedBigInteger('type_doc_id')->nullable();
            
            // File Upload
            $table->string('upload_document', 255)->nullable();
            
            // User Tracking
            $table->integer('user_create')->nullable();
            $table->integer('user_update')->nullable();
            
            // Timestamps
            $table->timestamp('create_at')->nullable();
            $table->timestamp('update_at')->nullable();
            
            // Foreign Key Constraints
            $table->foreign('pipeline_id')
                  ->references('pipeline_id')
                  ->on('mst_pipeline')
                  ->onDelete('cascade');
            
            // Jika ada tabel master untuk tipe dokumen
            $table->foreign('type_doc_id')
                  ->references('id')
                  ->on('master_type_docs')
                  ->onDelete('set null');
            
            // Indexes untuk performa query
            $table->index('pipeline_id');
            $table->index('type_doc_id');
            $table->index('user_create');
            $table->index('user_update');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mst_pipeline_doc');
    }
};