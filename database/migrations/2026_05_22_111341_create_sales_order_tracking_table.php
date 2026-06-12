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
       Schema::create('sales_order_tracking', function (Blueprint $table) {
    $table->id();
    $table->foreignId('sales_order_id')->constrained()->onDelete('cascade');
    $table->string('status_so'); // preparation, production, shipping, dll
    $table->text('keterangan')->nullable(); // notes/rencana tanggal kirim dll
    $table->string('rencana_tanggal_kirim')->nullable(); // bisa disimpan di keterangan atau kolom terpisah
    $table->foreignId('created_by')->nullable()->constrained('users');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_order_tracking');
    }
};
