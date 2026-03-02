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
        // Schema::create('supplier_product', function (Blueprint $table) {
        //     $table->id();
        //     $table->unsignedBigInteger('supplier_id');
        //     $table->unsignedBigInteger('product_id');
        //     $table->decimal('price', 12, 2);
        //     $table->string('unit');
        //     $table->timestamps();

        //     $table->foreign('supplier_id')->references('supplier_id')->on('mst_supplier')->onDelete('cascade');
        //     $table->foreign('product_id')->references('product_id')->on('mst_product')->onDelete('cascade');
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::dropIfExists('supplier_product');
    }
};
