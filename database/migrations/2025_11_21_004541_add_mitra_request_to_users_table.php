<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('request_mitra')->default(false);
            $table->text('mitra_request_reason')->nullable();
            $table->timestamp('mitra_requested_at')->nullable();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['request_mitra', 'mitra_request_reason', 'mitra_requested_at']);
        });
    }
};