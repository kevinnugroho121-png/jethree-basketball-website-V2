<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('absensis', 'pelatih_hadir_id')) {
            Schema::table('absensis', function (Blueprint $table) {
                $table->foreignId('pelatih_hadir_id')->nullable()->after('catatan')->constrained('pelatihs')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('absensis', 'pelatih_hadir_id')) {
            Schema::table('absensis', function (Blueprint $table) {
                $table->dropConstrainedForeignId('pelatih_hadir_id');
            });
        }
    }
};
