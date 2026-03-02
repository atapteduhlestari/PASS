<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('sales_orders', function (Blueprint $table) {

            $table->decimal('subtotal', 18, 2)->default(0)->after('alamat_proyek');

            $table->decimal('diskon', 18, 2)->default(0)->after('subtotal');

            $table->decimal('total_setelah_diskon', 18, 2)
                ->default(0)
                ->after('diskon');

            $table->decimal('ppn_persen', 5, 2)
                ->default(11)
                ->after('total_setelah_diskon');
        });
    }

    public function down(): void
    {
        Schema::table('sales_orders', function (Blueprint $table) {
            $table->dropColumn([
                'subtotal',
                'diskon',
                'total_setelah_diskon',
                'ppn_persen'
            ]);
        });
    }
};
