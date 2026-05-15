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
        Schema::create('mst_projectreg', function (Blueprint $table) {
            $table->id();
            
            // Field yang diminta
            $table->string('projectreg_name', 200);
            $table->char('projectreg_type', 1); // Q1/Q2/Q3 atau kode lain
            $table->string('bci_id', 20);
            $table->integer('bci_stage_id');
            $table->integer('bci_status_id');
            $table->text('catatan')->nullable();
            $table->text('alamat_proyek')->nullable();
            $table->integer('kode_wilayah_id');
            $table->text('suggested_product')->nullable();
            $table->double('estimate_value')->nullable();
            $table->date('estimate_const_start')->nullable();
            $table->date('estimate_const_end')->nullable();
            $table->char('collaboration', 1)->nullable(); // Y/N atau lainnya
            $table->string('slug', 255)->unique();
            $table->integer('user_date'); // User yang membuat (timestamp)
            $table->integer('user_update'); // User yang mengupdate
            
            $table->timestamps();
            
            // Index untuk mempercepat pencarian
            $table->index('projectreg_name');
            $table->index('projectreg_type');
            $table->index('bci_id');
            $table->index('bci_stage_id');
            $table->index('bci_status_id');
            $table->index('kode_wilayah_id');
            $table->index('slug');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_mst_projectreg');
    }
};