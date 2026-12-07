<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('master_materis', function (Blueprint $table) {
            $table->string('gender')->nullable()->after('kategori');
            $table->string('bulan', 7)->nullable()->after('gender');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('master_materis', function (Blueprint $table) {
            $table->dropColumn(['gender', 'bulan']);
        });
    }
};
