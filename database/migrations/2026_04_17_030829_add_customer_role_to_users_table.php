<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        // Modify the existing role enum to add 'customer' and set default
        DB::statement("ALTER TABLE users MODIFY COLUMN `role` ENUM('admin', 'agent', 'client', 'customer') DEFAULT 'customer'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        // Revert: adjust enum and default (note: primary migration handles customer default)
        DB::statement("ALTER TABLE users MODIFY COLUMN `role` ENUM('admin', 'agent', 'client', 'customer') DEFAULT 'customer'");
    }
};
