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
 Schema::create('competitions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('mitra_id')->constrained('users');
        $table->foreignId('category_id')->constrained();
        $table->string('title');
        $table->string('slug')->unique();
        $table->text('description');
        $table->text('requirements');
        $table->text('benefits');
        $table->string('poster')->nullable();
        $table->date('registration_start');
        $table->date('registration_end');
        $table->date('competition_start')->nullable();
        $table->date('competition_end')->nullable();
        $table->enum('type', ['online', 'offline', 'hybrid']);
        $table->string('location')->nullable();
        $table->string('website')->nullable();
        $table->decimal('fee', 10, 2)->default(0);
        $table->integer('max_participants')->nullable();
        $table->integer('current_participants')->default(0);
        $table->enum('status', ['draft', 'pending', 'approved', 'rejected', 'active', 'completed'])->default('draft');
        $table->integer('views')->default(0);
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('competitions');
    }
};
