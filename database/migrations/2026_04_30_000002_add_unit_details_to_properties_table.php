<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            if (! Schema::hasColumn('properties', 'bedrooms')) {
                $table->unsignedTinyInteger('bedrooms')->nullable()->after('location');
            }

            if (! Schema::hasColumn('properties', 'bathrooms')) {
                $table->unsignedTinyInteger('bathrooms')->nullable()->after('bedrooms');
            }

            if (! Schema::hasColumn('properties', 'has_ac')) {
                $table->boolean('has_ac')->default(false)->after('bathrooms');
            }

            if (! Schema::hasColumn('properties', 'has_launderette')) {
                $table->boolean('has_launderette')->default(false)->after('has_ac');
            }

            if (! Schema::hasColumn('properties', 'has_parking')) {
                $table->boolean('has_parking')->default(false)->after('has_launderette');
            }
        });
    }

    public function down(): void
    {
        $columns = collect([
            'bedrooms',
            'bathrooms',
            'has_ac',
            'has_launderette',
            'has_parking',
        ])->filter(fn ($column) => Schema::hasColumn('properties', $column))->all();

        if ($columns !== []) {
            Schema::table('properties', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};
