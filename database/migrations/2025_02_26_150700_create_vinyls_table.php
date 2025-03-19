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
        Schema::create('vinyls', function (Blueprint $table) {
            $table->id();
            $table->string('catalog_number')->unique();
            $table->string('title');
            $table->string('album');
            $table->text('description')->nullable();
            $table->date('release_date')->nullable();
            $table->string('edition')->nullable();
            $table->string('format')->nullable();
            $table->integer('duration_minutes')->nullable();
            $table->string('dimensions')->nullable();
            $table->decimal('weight', 8, 2)->nullable();
            $table->string('cover_condition')->nullable();
            $table->text('track_list')->nullable();
            $table->boolean('is_active')->default(true);
            $table->decimal('avg_rating', 3, 2)->default(0);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vinyls');
    }
};
