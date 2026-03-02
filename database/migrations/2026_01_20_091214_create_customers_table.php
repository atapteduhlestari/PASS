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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();

            $table->string('id_customer')->unique();

            // Relasi ke partners
            $table->foreignId('partner_id')
                ->constrained('partners')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('nama');
            $table->text('alamat');
            $table->string('kota');
            $table->string('telepon', 20);
            $table->string('npwp', 25)->nullable();

            // Dropdown tipe customer
            $table->string('tipe_customer');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
