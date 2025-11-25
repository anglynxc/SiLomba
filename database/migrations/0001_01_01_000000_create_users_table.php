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
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            
            $table->enum('role', ['admin', 'mitra', 'user'])->default('user');
            
            $table->string('avatar')->nullable(); 
            $table->string('phone', 20)->nullable();
            $table->text('bio')->nullable(); 
            $table->string('organization')->nullable(); 
            
            $table->boolean('is_verified')->default(false);
            
            $table->string('website')->nullable();
            $table->string('facebook')->nullable();
            $table->string('instagram')->nullable();
            $table->string('twitter')->nullable();
            $table->string('linkedin')->nullable();
            
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('province')->nullable();
            $table->string('postal_code', 10)->nullable();
            
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            
            $table->integer('login_count')->default(0);
            $table->timestamp('last_login_at')->nullable();
            
            $table->boolean('is_active')->default(true);
            $table->boolean('is_banned')->default(false);
            $table->text('ban_reason')->nullable();
            
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes(); 
        });

        Schema::table('users', function (Blueprint $table) {
            $table->index('role');
            $table->index('is_verified');
            $table->index('is_active');
            $table->index('created_at');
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