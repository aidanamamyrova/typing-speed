<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddParentIdToReviewsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
   
       public function up(): void
{
    Schema::table('reviews', function (Blueprint $table) {
        $table->foreignId('parent_id')->nullable()->constrained('reviews')->nullOnDelete();
        $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
    });
}

  
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('reviews', function (Blueprint $table) {
            //
        });
    }
}
