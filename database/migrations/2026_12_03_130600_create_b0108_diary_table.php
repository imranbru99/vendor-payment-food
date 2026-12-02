<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0108_diary', function (Blueprint $table) {
            $table->id();
            $table->string('entry_title');
            $table->string('location_name');
            $table->string('severity');
            $table->string('witness_name');
            $table->string('attachment_ref');
            $table->string('next_step');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0108_diary');
    }
};
