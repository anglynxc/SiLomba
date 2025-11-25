<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('mitra_requests', function (Blueprint $table) {
            // Tambah semua kolom yang missing
            if (!Schema::hasColumn('mitra_requests', 'organization_description')) {
                $table->text('organization_description')->nullable()->after('organization_name');
            }
            
            if (!Schema::hasColumn('mitra_requests', 'phone')) {
                $table->string('phone')->nullable()->after('organization_description');
            }
            
            if (!Schema::hasColumn('mitra_requests', 'reason')) {
                $table->text('reason')->after('phone');
            }
            
            if (!Schema::hasColumn('mitra_requests', 'status')) {
                $table->string('status')->default('pending')->after('reason');
            }
            
            // Kolom untuk admin processing
            if (!Schema::hasColumn('mitra_requests', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable()->after('status');
            }
            
            if (!Schema::hasColumn('mitra_requests', 'processed_by')) {
                $table->foreignId('processed_by')->nullable()->constrained('users')->after('rejection_reason');
            }
            
            if (!Schema::hasColumn('mitra_requests', 'processed_at')) {
                $table->timestamp('processed_at')->nullable()->after('processed_by');
            }
        });
    }

    public function down()
    {
        Schema::table('mitra_requests', function (Blueprint $table) {
            $table->dropColumn([
                'organization_description',
                'phone', 
                'reason',
                'status',
                'rejection_reason',
                'processed_by',
                'processed_at'
            ]);
        });
    }
};