<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'account_password_encrypted')) {
            Schema::table('users', function (Blueprint $table) {
                $table->text('account_password_encrypted')->nullable()->after('password');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'account_password_encrypted')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('account_password_encrypted');
            });
        }
    }
};
