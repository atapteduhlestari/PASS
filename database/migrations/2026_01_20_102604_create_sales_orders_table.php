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
    Schema::create('sales_orders', function (Blueprint $table) {
        $table->id();

        // Relasi utama
        $table->foreignId('partner_id')
            ->constrained('partners')
            ->cascadeOnUpdate()
            ->restrictOnDelete();

        $table->foreignId('customer_id')
            ->constrained('customers')
            ->cascadeOnUpdate()
            ->restrictOnDelete();

        // Identitas SO
        $table->string('so_number')->unique(); // SO-0002
        $table->date('so_date'); // Tgl Sales Order

        // Proyek
        $table->string('project_number')->nullable(); // No Proyek
        $table->string('project_name')->nullable();   // Nama Proyek

        // Referensi & pembayaran
        $table->string('reference_number')->nullable(); // No Reff Penawaran
        $table->string('payment_term'); // Cash Before Delivery

        // Pengiriman
        $table->text('delivery_address'); // Kirim ke

        // Perhitungan
        $table->decimal('sub_total', 15, 2);
        $table->decimal('ppn_percentage', 5, 2)->default(11);
        $table->decimal('ppn_amount', 15, 2);
        $table->decimal('grand_total', 15, 2);

        // Terbilang (disimpan biar konsisten)
        $table->string('terbilang');

        // Status SO
        $table->enum('status', [
            'draft',
            'submitted',
            'approved',
            'cancelled'
        ])->default('draft');

        $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_orders');
    }
};
