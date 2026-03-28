<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('account_type', 20)->default('user')->after('is_admin');
            $table->string('seller_status', 30)->default('not_requested')->after('account_type');
            $table->timestamp('seller_requested_at')->nullable()->after('seller_status');
            $table->timestamp('seller_approved_at')->nullable()->after('seller_requested_at');
            $table->foreignId('seller_approved_by')->nullable()->after('seller_approved_at')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('seller_approved_by');
            $table->dropColumn(['account_type', 'seller_status', 'seller_requested_at', 'seller_approved_at']);
        });
    }
};