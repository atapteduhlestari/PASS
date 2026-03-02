<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('sales_order_items', function (Blueprint $table) {

            $table->decimal('diskon_persen', 5, 2)
                ->default(0)
                ->after('harga');

            $table->decimal('diskon_nominal', 18, 2)
                ->default(0)
                ->after('diskon_persen');

            $table->decimal('harga_setelah_diskon', 18, 2)
                ->default(0)
                ->after('diskon_nominal');
        });
    }

    public function down(): void
    {
        Schema::table('sales_order_items', function (Blueprint $table) {
            $table->dropColumn([
                'diskon_persen',
                'diskon_nominal',
                'harga_setelah_diskon'
            ]);
        });
    }
};
