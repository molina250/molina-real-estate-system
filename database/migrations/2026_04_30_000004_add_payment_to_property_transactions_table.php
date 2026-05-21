<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('property_transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('property_transactions', 'payment_months')) {
                $table->integer('payment_months')->nullable()->after('offer_amount');
            }
            if (!Schema::hasColumn('property_transactions', 'down_payment_amount')) {
                $table->decimal('down_payment_amount', 15, 2)->nullable()->after('payment_months');
            }
            if (!Schema::hasColumn('property_transactions', 'down_payment_paid_at')) {
                $table->timestamp('down_payment_paid_at')->nullable()->after('down_payment_amount');
            }
            if (!Schema::hasColumn('property_transactions', 'payment_status')) {
                $table->string('payment_status')->default('pending')->after('down_payment_paid_at'); // pending, paid, cancelled
            }
        });
    }

    public function down(): void
    {
        Schema::table('property_transactions', function (Blueprint $table) {
            $table->dropColumn(['payment_months', 'down_payment_amount', 'down_payment_paid_at', 'payment_status']);
        });
    }
};
