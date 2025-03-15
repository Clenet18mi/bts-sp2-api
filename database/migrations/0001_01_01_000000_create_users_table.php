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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->string('password');
            $table->string('last_name')->nullable();
            $table->string('first_name')->nullable();
            $table->string('phone')->nullable();
            $table->json('address')->nullable();
            $table->date('birth_date')->nullable();
            $table->date('registration_date')->nullable();
            $table->date('last_connexion')->nullable();
            $table->timestamp('last_login')->nullable();
            $table->string('status')->default('active');
            $table->string('profile_image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('activation_token')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
