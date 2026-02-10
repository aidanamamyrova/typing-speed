<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProfileFieldsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */

public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('gender')->nullable()->after('email');
        $table->date('birth_date')->nullable()->after('gender');
        $table->string('country', 120)->nullable()->after('birth_date');
        $table->string('city', 120)->nullable()->after('country');
        $table->text('bio')->nullable()->after('city');
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['gender','birth_date','country','city','bio']);
    });
}


}
