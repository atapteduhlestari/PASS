<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up()
    {
        Schema::table('product_accessories', function (Blueprint $table) {

            if (Schema::hasColumn('product_accessories', 'is_required')) {
                $table->dropColumn('is_required');
            }
        });
    }

    public function down()
    {
        Schema::table('product_accessories', function (Blueprint $table) {

            if (!Schema::hasColumn('product_accessories', 'is_required')) {
                $table->boolean('is_required')->default(false);
            }
        });
    }
};
