<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('property_transactions', 'payment_months')) {
            Schema::table('property_transactions', function (Blueprint $table) {
                $table->unsignedInteger('payment_months')->nullable()->default(null)->after('offer_amount');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('property_transactions', 'payment_months')) {
            Schema::table('property_transactions', function (Blueprint $table) {
                $table->dropColumn('payment_months');
            });
        }
    }
};
