<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // The missing column
            $table->text('description');
            $table->enum('type', ['house', 'condo']);
            $table->enum('status', ['available', 'reserved', 'sold'])->default('available');
            $table->decimal('price', 15, 2);
            $table->string('thumbnail');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};