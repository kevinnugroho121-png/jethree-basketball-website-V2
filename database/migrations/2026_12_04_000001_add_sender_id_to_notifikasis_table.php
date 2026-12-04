<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('notifikasis', 'sender_id')) {
            Schema::table('notifikasis', function (Blueprint $table) {
                $table->unsignedBigInteger('sender_id')->nullable()->after('user_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('notifikasis', 'sender_id')) {
            Schema::table('notifikasis', function (Blueprint $table) {
                $table->dropColumn('sender_id');
            });
        }
    }
};
