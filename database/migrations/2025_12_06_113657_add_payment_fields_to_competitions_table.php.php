<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('competitions', function (Blueprint $table) {
            // ===== PAYMENT FIELDS =====
            
            // Payment method (bank transfer, e-wallet, etc)
            if (!Schema::hasColumn('competitions', 'payment_method')) {
                $table->enum('payment_method', ['bank', 'dana', 'gopay', 'ovo', 'other'])
                    ->nullable()
                    ->after('fee');
            }
            
            // Payment account name (nama pemilik rekening)
            if (!Schema::hasColumn('competitions', 'payment_account_name')) {
                $table->string('payment_account_name', 255)
                    ->nullable()
                    ->after('payment_method');
            }
            
            // Payment account number (nomor rekening/ewallet)
            if (!Schema::hasColumn('competitions', 'payment_account_number')) {
                $table->string('payment_account_number', 255)
                    ->nullable()
                    ->after('payment_account_name');
            }
            
            // Payment instructions (panduan pembayaran)
            if (!Schema::hasColumn('competitions', 'payment_instructions')) {
                $table->text('payment_instructions')
                    ->nullable()
                    ->after('payment_account_number');
            }
            
            // ===== CONTACT FIELD =====
            
            // Organizer phone (kontak panitia)
            if (!Schema::hasColumn('competitions', 'organizer_phone')) {
                $table->string('organizer_phone', 20)
                    ->nullable()
                    ->after('payment_instructions');
            }
            
            // ===== ADMIN APPROVAL FIELDS =====
            
            // Approval timestamp
            if (!Schema::hasColumn('competitions', 'approved_at')) {
                $table->timestamp('approved_at')
                    ->nullable()
                    ->after('status');
            }
            
            // Admin who approved
            if (!Schema::hasColumn('competitions', 'approved_by')) {
                $table->foreignId('approved_by')
                    ->nullable()
                    ->constrained('users')
                    ->onDelete('set null')
                    ->after('approved_at');
            }
            
            // Rejection timestamp
            if (!Schema::hasColumn('competitions', 'rejected_at')) {
                $table->timestamp('rejected_at')
                    ->nullable()
                    ->after('approved_by');
            }
            
            // Admin who rejected
            if (!Schema::hasColumn('competitions', 'rejected_by')) {
                $table->foreignId('rejected_by')
                    ->nullable()
                    ->constrained('users')
                    ->onDelete('set null')
                    ->after('rejected_at');
            }
            
            // Rejection reason
            if (!Schema::hasColumn('competitions', 'rejection_reason')) {
                $table->text('rejection_reason')
                    ->nullable()
                    ->after('rejected_by');
            }
            
            // ===== STATISTICS FIELD =====
            
            // View count
            if (!Schema::hasColumn('competitions', 'views')) {
                $table->integer('views')
                    ->default(0)
                    ->after('rejection_reason');
            }
        });
    }

    public function down(): void
    {
        Schema::table('competitions', function (Blueprint $table) {
            // List semua kolom yang mungkin di-drop
            $columns = [
                'payment_method',
                'payment_account_name',
                'payment_account_number',
                'payment_instructions',
                'organizer_phone',
                'approved_at',
                'approved_by',
                'rejected_at',
                'rejected_by',
                'rejection_reason',
                'views'
            ];
            
            // Drop hanya kolom yang ada
            foreach ($columns as $column) {
                if (Schema::hasColumn('competitions', $column)) {
                    $table->dropColumn($column);
                }
            }
            
            // Drop foreign key constraints secara manual
            $sm = Schema::getConnection()->getDoctrineSchemaManager();
            $tableName = $table->getTable();
            $foreignKeys = $sm->listTableForeignKeys($tableName);
            
            foreach ($foreignKeys as $foreignKey) {
                if ($foreignKey->getName() === 'competitions_approved_by_foreign') {
                    $table->dropForeign(['approved_by']);
                }
                if ($foreignKey->getName() === 'competitions_rejected_by_foreign') {
                    $table->dropForeign(['rejected_by']);
                }
            }
        });
    }
};