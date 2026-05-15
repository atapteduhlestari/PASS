<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('user_name');
            $table->string('user_role'); // admin, sbu, partner
            $table->string('action'); // create, read, update, delete, view, login, logout, export, print
            $table->string('module'); // produk, customer, sales-order, dll
            $table->string('module_id')->nullable(); // ID data yang diakses
            $table->string('slug')->nullable(); // Slug data
            $table->text('description')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('url')->nullable();
            $table->string('method', 10)->nullable();
            $table->json('old_data')->nullable();
            $table->json('new_data')->nullable();
            $table->timestamps();
            
            // Index untuk query cepat
            $table->index(['user_id', 'created_at']);
            $table->index(['module', 'action']);
            $table->index('created_at');
            $table->index('user_role');
        });
    }

    public function down()
    {
        Schema::dropIfExists('activity_logs');
    }
};