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
        Schema::create('mst_projectreg_doc', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('projectreg_id');
            $table->bigInteger('type_doc_id');
            $table->string('upload_document', 255);
            $table->integer('user_date');
            $table->integer('user_update');
            $table->timestamps();
            
            // Add indexes for better performance
            $table->index('projectreg_id');
            $table->index('type_doc_id');
            
            // Optional: Add foreign key constraints
            // $table->foreign('projectreg_id')->references('id')->on('mst_projectreg')->onDelete('cascade');
            // $table->foreign('type_doc_id')->references('id')->on('mst_type_doc')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mst_projectreg_doc');
    }
};