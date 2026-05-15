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
        Schema::create('mst_pipeline', function (Blueprint $table) {
            $table->id('pipeline_id'); // BIGSERIAL sebagai primary key
            
            // Informasi Dasar Pipeline
            $table->string('pipeline_name', 200);
            $table->string('pipeline_code', 20)->unique();
            
            // Relasi
            $table->unsignedBigInteger('cust_id')->nullable();
            $table->unsignedBigInteger('projectreg_id')->nullable();
            $table->string('projectreg_name', 200)->nullable();
            $table->char('projectreg_type', 1)->nullable()->comment('Tipe Project Registration');
            
            // BCI (Business Cycle Information)
            $table->string('bci_id', 20)->nullable();
            $table->integer('bci_stage_id')->nullable();
            $table->integer('bci_status_id')->nullable();
            
            // Catatan dan Alamat
            $table->text('catatan')->nullable();
            $table->text('alamat_proyek')->nullable();
            
            // Wilayah
            $table->integer('kode_wilayah_id')->nullable();
            
            // Produk dan Nilai
            $table->text('suggested_product')->nullable();
            $table->double('estimate_value')->nullable()->default(0);
            
            // Tanggal Estimasi
            $table->date('estimate_const_start')->nullable();
            $table->date('estimate_const_end')->nullable();
            
            // Collaboration
            $table->char('collaboration', 1)->nullable()->default('N')->comment('Y = Yes, N = No');
            
            // Slug untuk URL
            $table->string('slug', 255)->unique();
            
            // Informasi Keuangan
            $table->decimal('subtotal', 12, 2)->nullable()->default(0);
            $table->decimal('diskon', 12, 2)->nullable()->default(0);
            $table->decimal('total_setelah_diskon', 12, 2)->nullable()->default(0);
            $table->decimal('ppn_persen', 12, 2)->nullable()->default(0);
            
            // User Tracking
            $table->integer('user_create')->nullable();
            $table->integer('user_update')->nullable();
            
            // Timestamps
            $table->timestamp('create_at')->nullable();
            $table->timestamp('update_at')->nullable();
            
            // Indexes untuk performa query
            $table->index('pipeline_code');
            $table->index('cust_id');
            $table->index('projectreg_id');
            $table->index('bci_stage_id');
            $table->index('bci_status_id');
            $table->index('kode_wilayah_id');
            $table->index('user_create');
            $table->index('user_update');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mst_pipeline');
    }
};