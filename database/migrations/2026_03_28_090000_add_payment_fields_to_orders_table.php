<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->string('payment_gateway')->nullable()->after('status');
            $table->string('payment_status', 30)->default('pending')->after('payment_gateway');
            $table->string('payment_reference')->nullable()->after('payment_status');
            $table->text('payment_url')->nullable()->after('payment_reference');
            $table->timestamp('paid_at')->nullable()->after('payment_url');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropColumn([
                'payment_gateway',
                'payment_status',
                'payment_reference',
                'payment_url',
                'paid_at',
            ]);
        });
    }
};
