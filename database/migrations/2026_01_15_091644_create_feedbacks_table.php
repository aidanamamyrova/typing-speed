<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFeedbacksTable extends Migration
{
public function up()
{
    Schema::create('feedback', function (\Illuminate\Database\Schema\Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
        $table->string('name', 120);
        $table->string('email', 190)->nullable();
        $table->text('message');
        $table->text('admin_reply')->nullable();
        $table->timestamps();

        $table->index(['created_at']);
        $table->index(['user_id', 'created_at']);
    });
}


    public function down()
    {
        Schema::dropIfExists('feedbacks');
    }
}
