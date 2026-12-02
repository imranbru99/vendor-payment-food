<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0108_cash', function (Blueprint $table) {
            $table->id();
            $table->string('money_title');
            $table->date('due_on')->nullable();
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->string('currency_code');
            $table->decimal('late_fee', 12, 2)->default(0);
            $table->boolean('approved_flag')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0108_cash');
    }
};
