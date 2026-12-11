<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'owner_pin')) {
                $table->string('owner_pin')->nullable()->after('password');
            }
            if (!Schema::hasColumn('users', 'admin_pin')) {
                $table->string('admin_pin')->nullable()->after('owner_pin');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['owner_pin', 'admin_pin']);
        });
    }
};