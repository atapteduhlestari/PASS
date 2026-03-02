<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();

            // Foreign key ke partners
            $table->foreignId('partner_id')
                ->constrained('partners')
                ->cascadeOnDelete();

            // Foreign key ke sbu_koordinators
            $table->foreignId('sbu_koordinator_id')
                ->constrained('sbu_koordinators')
                ->cascadeOnDelete();

            // Foreign key ke customer_types
            $table->foreignId('customer_type_id')
                ->constrained('customer_types')
                ->cascadeOnDelete();

            $table->string('company_name');
            $table->string('customer_name');
            $table->string('email');
            $table->string('phone');
            $table->text('address');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('customers');
    }
};
