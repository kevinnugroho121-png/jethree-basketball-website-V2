<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // The existing MySQL migration already widens its native enum. SQLite
        // enforces the original two-value enum as a CHECK constraint, so widen
        // its column to a string to support the same payment states.
        if (DB::getDriverName() === 'sqlite') {
            Schema::table('tagihans', function (Blueprint $table) {
                $table->string('status')->default('Belum Lunas')->change();
            });
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            Schema::table('tagihans', function (Blueprint $table) {
                $table->enum('status', ['Belum Lunas', 'Lunas'])->default('Belum Lunas')->change();
            });
        }
    }
};
