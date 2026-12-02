<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fitness_aims', function (Blueprint $table) {
            $table->id();
            $table->string('aim');
            $table->string('measure');
            $table->string('target');
            $table->date('by_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fitness_aims');
    }
};
