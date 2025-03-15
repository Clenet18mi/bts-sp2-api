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
        Schema::create('vinyl_copies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vinyl_id')->constrained('vinyls', 'id')->onDelete('cascade');
            $table->string('barcode')->unique();
            $table->string('physical_condition')->nullable();
            $table->string('location')->nullable();
            $table->date('acquisition_date')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->string('supplier')->nullable();
            $table->string('status')->default('available');
            $table->integer('circulation_count')->default(0);
            $table->date('last_inventory_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vinyl_copies');
    }
};
