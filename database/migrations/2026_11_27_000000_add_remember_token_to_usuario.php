<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Laravel's "remember me" stores a token on the authenticatable model. The
 * legacy `usuario` table never had that column, so logging in with the
 * "remember" checkbox ticked failed with a 500 (undefined column).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('usuario', 'remember_token')) {
            Schema::table('usuario', function (Blueprint $table) {
                $table->rememberToken();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('usuario', 'remember_token')) {
            Schema::table('usuario', function (Blueprint $table) {
                $table->dropRememberToken();
            });
        }
    }
};
