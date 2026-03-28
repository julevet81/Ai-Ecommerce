<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('billing_full_name')->nullable()->after('seller_approved_by');
            $table->string('billing_phone')->nullable()->after('billing_full_name');
            $table->string('billing_address')->nullable()->after('billing_phone');
            $table->string('billing_city')->nullable()->after('billing_address');
            $table->string('billing_postal_code')->nullable()->after('billing_city');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn([
                'billing_full_name',
                'billing_phone',
                'billing_address',
                'billing_city',
                'billing_postal_code',
            ]);
        });
    }
};
