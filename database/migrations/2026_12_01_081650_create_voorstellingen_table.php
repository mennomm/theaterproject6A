<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('voorstellingen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('genre_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->string('titel');
            $table->string('maker1');
            $table->string('maker2');
            $table->string('beschrijving');
            $table->integer('duur_minuten');
            $table->integer('minimumleeftijd')->nullable();
            $table->integer('ticketprijs');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voorstellingen');
    }
};
