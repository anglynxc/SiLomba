<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  // di file migration
public function up()
{
    Schema::table('competitions', function (Blueprint $table) {
        $table->string('payment_method')->default('bank')->after('description');
        $table->string('payment_account_name')->nullable()->after('payment_method');
        $table->string('payment_account_number')->nullable()->after('payment_account_name');
        $table->string('organizer_phone')->nullable()->after('payment_account_number');
        $table->text('payment_instructions')->nullable()->after('organizer_phone');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('competitions', function (Blueprint $table) {
            //
        });
    }
};
