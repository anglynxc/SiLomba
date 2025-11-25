<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('competitions', function (Blueprint $table) {
            // Tambah kolom untuk admin approval
            if (!Schema::hasColumn('competitions', 'approved_at')) {
                $table->timestamp('approved_at')->nullable()->after('status');
            }
            
            if (!Schema::hasColumn('competitions', 'approved_by')) {
                $table->foreignId('approved_by')->nullable()->constrained('users')->after('approved_at');
            }
            
            if (!Schema::hasColumn('competitions', 'rejected_at')) {
                $table->timestamp('rejected_at')->nullable()->after('approved_by');
            }
            
            if (!Schema::hasColumn('competitions', 'rejected_by')) {
                $table->foreignId('rejected_by')->nullable()->constrained('users')->after('rejected_at');
            }
            
            if (!Schema::hasColumn('competitions', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable()->after('rejected_by');
            }
        });
    }

    public function down()
    {
        Schema::table('competitions', function (Blueprint $table) {
            $table->dropColumn([
                'approved_at',
                'approved_by',
                'rejected_at', 
                'rejected_by',
                'rejection_reason'
            ]);
        });
    }
};