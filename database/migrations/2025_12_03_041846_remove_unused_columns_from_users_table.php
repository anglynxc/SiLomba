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
        Schema::table('users', function (Blueprint $table) {
            // Hapus kolom-kolom yang tidak digunakan
            // Kolom Social Media (tidak dipakai)
            $table->dropColumn('website');
            $table->dropColumn('facebook');
            $table->dropColumn('instagram');
            $table->dropColumn('twitter');
            $table->dropColumn('linkedin');
            
            // Kolom Alamat (tidak dipakai)
            $table->dropColumn('address');
            $table->dropColumn('city');
            $table->dropColumn('province');
            $table->dropColumn('postal_code');
            
            // Kolom Personal Info (tidak dipakai)
            $table->dropColumn('date_of_birth');
            $table->dropColumn('gender');
            
            // Kolom Mitra Request (sudah ada di tabel terpisah)
            $table->dropColumn('request_mitra');
            $table->dropColumn('mitra_request_reason');
            $table->dropColumn('mitra_requested_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Jika perlu rollback, tambahkan kembali kolomnya
            $table->string('website')->nullable()->after('organization');
            $table->string('facebook')->nullable()->after('website');
            $table->string('instagram')->nullable()->after('facebook');
            $table->string('twitter')->nullable()->after('instagram');
            $table->string('linkedin')->nullable()->after('twitter');
            
            $table->string('address')->nullable()->after('linkedin');
            $table->string('city')->nullable()->after('address');
            $table->string('province')->nullable()->after('city');
            $table->string('postal_code', 10)->nullable()->after('province');
            
            $table->date('date_of_birth')->nullable()->after('postal_code');
            $table->enum('gender', ['male', 'female', 'other'])->nullable()->after('date_of_birth');
            
            $table->boolean('request_mitra')->default(false)->after('gender');
            $table->text('mitra_request_reason')->nullable()->after('request_mitra');
            $table->timestamp('mitra_requested_at')->nullable()->after('mitra_request_reason');
        });
    }
};