<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sport_events', function (Blueprint $table) {
            $table->id();
            $table->string('sport_type');               // Futbol, Kurash, Boks, Shaxmat, Voleybol...
            $table->string('league_uz');                // Musobaqa / Liga nomi
            $table->string('league_ru')->nullable();
            $table->string('team_home');                // 1-jamoa / sportchi
            $table->string('team_away');                // 2-jamoa / sportchi
            $table->integer('score_home')->nullable();  // 1-jamoa hisobi
            $table->integer('score_away')->nullable();  // 2-jamoa hisobi
            $table->dateTime('event_date');             // O'yin sanasi va vaqti
            $table->string('location')->nullable();     // Stadion / Manzil
            $table->string('status')->default('scheduled'); // scheduled | live | finished
            $table->text('description_uz')->nullable();
            $table->text('description_ru')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sport_events');
    }
};
