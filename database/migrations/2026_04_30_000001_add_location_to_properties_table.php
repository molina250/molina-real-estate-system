<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('properties', 'location')) {
            Schema::table('properties', function (Blueprint $table) {
                $table->string('location')->nullable()->after('type');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('properties', 'location')) {
            Schema::table('properties', function (Blueprint $table) {
                $table->dropColumn('location');
            });
        }
    }
};
