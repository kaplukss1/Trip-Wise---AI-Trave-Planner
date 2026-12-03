<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel users (jika user dihapus, trip ikut terhapus)
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); 
            $table->string('destination');
            $table->integer('days');
            $table->decimal('budget', 15, 2);
            $table->string('travel_style');
            $table->jsonb('itinerary')->nullable(); // Pakai jsonb karena kita pakai PostgreSQL
            $table->string('slug')->unique();
            $table->boolean('is_public')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};