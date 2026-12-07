<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwals', function (Blueprint $table) {
            if (Schema::hasColumn('jadwals', 'pelatih_id')) {
                $table->unsignedBigInteger('pelatih_id')->nullable()->change();
            }
            if (!Schema::hasColumn('jadwals', 'gender')) {
                $table->string('gender', 30)->nullable()->after('kategori');
            }
        });

        Schema::table('pelatihs', function (Blueprint $table) {
            if (Schema::hasColumn('pelatihs', 'kategori_fokus')) {
                $table->string('kategori_fokus')->nullable()->change();
            }
            if (Schema::hasColumn('pelatihs', 'gender_fokus')) {
                $table->string('gender_fokus')->nullable()->change();
            }
        });

        if (!Schema::hasTable('jadwal_pelatih_hadir')) {
            Schema::create('jadwal_pelatih_hadir', function (Blueprint $table) {
                $table->id();
                $table->foreignId('jadwal_id')->constrained('jadwals')->cascadeOnDelete();
                $table->foreignId('pelatih_id')->constrained('pelatihs')->cascadeOnDelete();
                $table->string('peran', 50)->nullable();
                $table->timestamps();

                $table->unique(['jadwal_id', 'pelatih_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_pelatih_hadir');

        Schema::table('jadwals', function (Blueprint $table) {
            if (Schema::hasColumn('jadwals', 'gender')) {
                $table->dropColumn('gender');
            }
        });
    }
};
