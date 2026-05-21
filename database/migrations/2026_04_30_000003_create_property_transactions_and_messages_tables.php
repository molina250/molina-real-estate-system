<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('agent_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status')->default('reserved');
            $table->dateTime('viewing_at')->nullable();
            $table->decimal('offer_amount', 15, 2)->nullable();
            $table->date('closing_target_at')->nullable();
            $table->timestamp('last_message_at')->nullable();
            $table->timestamps();

            $table->unique(['property_id', 'customer_id']);
            $table->index(['agent_id', 'status']);
            $table->index(['customer_id', 'status']);
        });

        Schema::create('transaction_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_transaction_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->text('body');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->index(['property_transaction_id', 'created_at']);
            $table->index(['sender_id', 'read_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaction_messages');
        Schema::dropIfExists('property_transactions');
    }
};
