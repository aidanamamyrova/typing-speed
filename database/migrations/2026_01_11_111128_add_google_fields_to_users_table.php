<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // уменьшаем длину, чтобы индекс точно прошёл на старых MySQL/MariaDB
            $table->string('provider', 50)->nullable()->after('remember_token');
            $table->string('provider_id', 191)->nullable()->after('provider');
            $table->string('avatar', 2048)->nullable()->after('provider_id');

            // теперь индекс безопасный по длине
            $table->unique(['provider', 'provider_id'], 'users_provider_provider_id_unique');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('users_provider_provider_id_unique');
            $table->dropColumn(['provider', 'provider_id', 'avatar']);
        });
    }
};
