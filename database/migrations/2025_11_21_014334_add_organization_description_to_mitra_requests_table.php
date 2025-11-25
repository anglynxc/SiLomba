<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('mitra_requests', function (Blueprint $table) {
            $table->text('organization_description')->nullable()->after('organization_name');
        });
    }

    public function down()
    {
        Schema::table('mitra_requests', function (Blueprint $table) {
            $table->dropColumn('organization_description');
        });
    }
};