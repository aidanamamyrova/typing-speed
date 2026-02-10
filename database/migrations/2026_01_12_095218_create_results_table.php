<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResultsTable extends Migration
{
   public function up(): void
{
    Schema::create('results', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

        $table->string('mode', 20); // practice | game
        $table->unsignedSmallInteger('wpm')->default(0);
        $table->unsignedTinyInteger('accuracy')->default(0); // 0-100
        $table->unsignedSmallInteger('errors')->default(0);
        $table->unsignedSmallInteger('duration_sec')->default(0);

        $table->text('meta')->nullable(); // если хочешь хранить JSON строкой, можно потом заменить
        $table->timestamps();

        $table->index(['user_id', 'created_at']);
        $table->index(['mode', 'created_at']);
    });

}

public function down(): void
{
    Schema::dropIfExists('results');
}

}