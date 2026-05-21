<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('property_transactions', function (Blueprint $table) {
            $table->index('property_id', 'property_transactions_property_id_index');
        });

        Schema::table('property_transactions', function (Blueprint $table) {
            $table->dropUnique('property_transactions_property_id_customer_id_unique');
        });

        Schema::table('property_transactions', function (Blueprint $table) {
            $table->index(['property_id', 'customer_id']);
        });
    }

    public function down(): void
    {
        Schema::table('property_transactions', function (Blueprint $table) {
            $table->dropIndex('property_transactions_property_id_customer_id_index');
        });

        Schema::table('property_transactions', function (Blueprint $table) {
            $table->unique(['property_id', 'customer_id']);
        });

        Schema::table('property_transactions', function (Blueprint $table) {
            $table->dropIndex('property_transactions_property_id_index');
        });
    }
};
