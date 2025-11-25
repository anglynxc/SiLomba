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
   Schema::create('registrations', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained();
        $table->foreignId('competition_id')->constrained();
        $table->string('team_name')->nullable();
        $table->string('phone');
        $table->string('email');
        $table->text('address');
        $table->string('institution');
        $table->string('proof_payment')->nullable();
        $table->text('additional_info')->nullable();
        $table->enum('status', ['pending', 'approved', 'rejected', 'waiting_payment'])->default('pending');
        $table->text('rejection_reason')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
