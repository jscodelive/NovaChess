<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alerts', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // low_stock, overdue_receivable, quality_anomaly, no_exchange_rate, low_milk_supply, high_expense
            $table->string('severity'); // critical, warning, info
            $table->string('title');
            $table->text('message');
            $table->string('entity_type')->nullable(); // Product, AccountsReceivable, etc.
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['type', 'severity']);
            $table->index('resolved_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alerts');
    }
};
