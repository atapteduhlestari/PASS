<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mst_unit', function (Blueprint $table) {
            $table->increments('unit_id'); // primary key
            $table->string('unit_name', 100);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mst_unit');
    }
};
