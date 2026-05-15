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
        Schema::create('mst_paramater', function (Blueprint $table) {
            $table->id();
            
            // Parameter HPP Produk Utama (dalam persen)
            $table->decimal('par_hpp_prod_utama', 5, 2)->default(0)->comment('HPP Produk Utama dalam persen');
            
            // Parameter HPP Produk Aksesoris (dalam persen) - BISA DESIMAL
            $table->decimal('par_hpp_prod_aksesoris', 5, 2)->default(0)->comment('HPP Produk Aksesoris dalam persen');
            
            // Parameter HPP Jasa (dalam persen) - TAMBAHAN UNTUK JASA
            $table->decimal('par_hpp_prod_jasa', 5, 2)->default(0)->comment('HPP Jasa dalam persen');
            
            // Metadata
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mst_paramater');
    }
};