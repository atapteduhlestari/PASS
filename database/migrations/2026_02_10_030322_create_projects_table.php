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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke partner
            $table->foreignId('partner_id')
                  ->constrained('partners')
                  ->cascadeOnDelete();

            // Relasi ke SBU Koordinator (opsional, jika sama dengan partner)
            $table->foreignId('sbu_koordinator_id')
                  ->nullable()
                  ->constrained('sbu_koordinators')
                  ->nullOnDelete();

            // Informasi proyek
            $table->string('project_name');        
            $table->string('client_name');         
            $table->string('category');            
            $table->string('type');                
            $table->string('email')->nullable();   
            $table->string('phone')->nullable();   
            $table->text('address')->nullable();   

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
