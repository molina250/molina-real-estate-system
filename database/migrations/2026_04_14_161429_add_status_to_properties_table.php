<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            // Adds the status with 'available' as the default (only if it doesn't exist)
            if (!Schema::hasColumn('properties', 'status')) {
                $table->enum('status', ['available', 'reserved', 'sold'])->default('available')->after('type');
            }
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};