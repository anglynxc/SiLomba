<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('competitions', function (Blueprint $table) {
            // Tambahkan kolom yang hilang
            if (!Schema::hasColumn('competitions', 'featured_in_homepage')) {
                $table->boolean('featured_in_homepage')->default(false)->after('slider_images');
            }
            
            if (!Schema::hasColumn('competitions', 'slider_order')) {
                $table->integer('slider_order')->default(99)->after('featured_in_homepage');
            }
        });
    }

    public function down(): void
    {
        Schema::table('competitions', function (Blueprint $table) {
            if (Schema::hasColumn('competitions', 'featured_in_homepage')) {
                $table->dropColumn('featured_in_homepage');
            }
            
            if (Schema::hasColumn('competitions', 'slider_order')) {
                $table->dropColumn('slider_order');
            }
        });
    }
};