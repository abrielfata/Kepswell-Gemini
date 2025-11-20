<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('live_sessions', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke users dan assets
            $table->foreignId('host_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('asset_id')->constrained('assets')->onDelete('cascade');
            
            // Jadwal (nullable dulu, untuk fase 2)
            $table->dateTime('scheduled_start')->nullable();
            $table->dateTime('scheduled_end')->nullable();
            
            // DATA LAPORAN (INTI FASE 1)
            $table->decimal('host_reported_gmv', 15, 2)->nullable(); // GMV dari host
            $table->string('screenshot_path')->nullable(); // Path gambar
            $table->text('gemini_raw_response')->nullable(); // Response Gemini (debug)
            
            // Status session
            $table->enum('status', ['PENDING', 'REPORTED', 'COMPLETED'])->default('PENDING');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('live_sessions');
    }
};