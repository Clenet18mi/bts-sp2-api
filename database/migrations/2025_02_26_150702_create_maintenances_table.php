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
        Schema::create('maintenances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('copy_id')->constrained('vinyl_copies', 'id');
            $table->string('type');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->string('status')->default('planned');
            $table->text('description')->nullable();
            $table->decimal('cost', 10, 2)->nullable();
            $table->foreignId('performed_by_user_id')->constrained('users', 'id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenances');
    }
};
