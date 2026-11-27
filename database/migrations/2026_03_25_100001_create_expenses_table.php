<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->string('category'); // labor, utilities, maintenance, transport, supplies, other
            $table->string('description');
            $table->decimal('amount_usd', 12, 2)->unsigned();
            $table->decimal('amount_bs', 14, 2)->unsigned()->nullable();
            $table->decimal('exchange_rate_used', 12, 6)->unsigned()->nullable();
            $table->date('expense_date');
            $table->boolean('is_recurring')->default(false);
            $table->string('recurrence_period')->nullable(); // weekly, biweekly, monthly
            $table->timestamps();

            $table->index('category');
            $table->index('expense_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
