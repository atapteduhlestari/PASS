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

            $table->string('nomor_so')->unique();
            $table->date('tanggal_so');

            $table->string('nomor_ref_pelanggan')->nullable();
            $table->string('nomor_kontrak')->nullable();
            $table->date('tanggal_kontrak')->nullable();

            $table->string('syarat_pembayaran')->nullable();

            $table->string('pemesan');
            $table->string('npwp')->nullable();

            $table->foreignId('user_create')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('user_update')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('nomor_proyek')->nullable();
            $table->string('nama_proyek')->nullable();
            $table->text('alamat_proyek')->nullable();

            $table->decimal('total_sebelum_ppn', 18, 2)->default(0);
            $table->decimal('ppn', 18, 2)->default(0);
            $table->decimal('total', 18, 2)->default(0);

            $table->string('nomor_bpb')->nullable();

            $table->enum('status', [
                'on_process',
                'terkirim',
                'batal'
            ])->default('on_process');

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
