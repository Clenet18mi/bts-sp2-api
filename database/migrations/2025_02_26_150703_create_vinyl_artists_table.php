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
        Schema::create('vinyl_artists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vinyl_id')->constrained('vinyls', 'id')->onDelete('cascade');
            $table->foreignId('artist_id')->constrained('artists', 'id')->onDelete('cascade');
            $table->string('role')->nullable();
            $table->timestamps();

            // Contrainte d'unicité pour éviter les doublons pour un même rôle
            $table->unique(['vinyl_id', 'artist_id', 'role']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vinyl_artists');
    }
};
