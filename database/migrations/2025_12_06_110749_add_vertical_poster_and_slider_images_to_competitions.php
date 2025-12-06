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
        Schema::table('competitions', function (Blueprint $table) {
            // Tambah kolom untuk poster vertikal (ukuran 600x800px)
            if (!Schema::hasColumn('competitions', 'vertical_poster')) {
                $table->string('vertical_poster')->nullable()->after('poster');
            }
            
            // Tambah kolom untuk gambar slider homepage (JSON array)
            if (!Schema::hasColumn('competitions', 'slider_images')) {
                $table->json('slider_images')->nullable()->after('vertical_poster');
            }
            
            // Tambah kolom untuk menandai apakah tampil di homepage
            if (!Schema::hasColumn('competitions', 'featured_in_homepage')) {
                $table->boolean('featured_in_homepage')->default(false)->after('slider_images');
            }
            
            // Tambah kolom untuk urutan tampil di slider
            if (!Schema::hasColumn('competitions', 'slider_order')) {
                $table->integer('slider_order')->default(99)->after('featured_in_homepage');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('competitions', function (Blueprint $table) {
            // Hanya drop jika kolom ada
            if (Schema::hasColumn('competitions', 'vertical_poster')) {
                $table->dropColumn('vertical_poster');
            }
            
            if (Schema::hasColumn('competitions', 'slider_images')) {
                $table->dropColumn('slider_images');
            }
            
            if (Schema::hasColumn('competitions', 'featured_in_homepage')) {
                $table->dropColumn('featured_in_homepage');
            }
            
            if (Schema::hasColumn('competitions', 'slider_order')) {
                $table->dropColumn('slider_order');
            }
        });
    }
};