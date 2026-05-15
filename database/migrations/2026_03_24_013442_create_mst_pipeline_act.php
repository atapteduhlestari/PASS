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
        Schema::create('mst_pipeline_act', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('partner_id')->comment('ID Partner');
            $table->string('pipeline_id', 25)->comment('ID Pipeline');
            $table->date('tanggal_activity')->comment('Tanggal Aktivitas');
            $table->unsignedInteger('type_visit')->comment('Tipe Visit (referensi ke master_visit_types)');
            $table->string('subject', 50)->comment('Subject Aktivitas');
            $table->text('result')->nullable()->comment('Hasil Aktivitas');
            $table->string('stage', 10)->nullable()->comment('Stage: op, win, lose');
            $table->decimal('pf', 5, 2)->nullable()->comment('Progress Percentage');
            $table->string('user_activity', 100)->nullable()->comment('User/PIC');
            $table->timestamps();
            
            // Index untuk performa query
            $table->index('partner_id');
            $table->index('pipeline_id');
            $table->index('tanggal_activity');
            $table->index('type_visit');
            
            // Foreign key constraints (opsional, tergantung struktur database)
            // $table->foreign('partner_id')->references('id')->on('mst_partner')->onDelete('cascade');
            // $table->foreign('pipeline_id')->references('pipeline_code')->on('mst_pipeline')->onDelete('cascade');
            // $table->foreign('type_visit')->references('id')->on('master_visit_types')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mst_pipeline_act');
    }
};