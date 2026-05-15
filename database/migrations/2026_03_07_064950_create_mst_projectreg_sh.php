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
        Schema::create('mst_projectreg_sh', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('projectreg_id');
            $table->bigInteger('customers_id');
            $table->char('send_status', 1)->comment('S=Send (Terkirim), N=Belum (Belum Terkirim)');
            $table->integer('user_date');
            $table->integer('user_update');
            $table->timestamps();
            
            // Optional: Add indexes for better performance
            $table->index('projectreg_id');
            $table->index('customers_id');
            $table->index('send_status');
            
            // Optional: Add foreign key constraints if needed
            // $table->foreign('projectreg_id')->references('id')->on('mst_projectreg')->onDelete('cascade');
            // $table->foreign('customers_id')->references('id')->on('mst_customers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mst_projectreg_sh');
    }
};