<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('intentions', function (Blueprint $table) {
            if (!Schema::hasColumn('intentions', 'heure_messe')) {
                $table->string('heure_messe', 20)->nullable()->after('jour_messe_detaille');
            }
        });
    }

    public function down(): void
    {
        Schema::table('intentions', function (Blueprint $table) {
            if (Schema::hasColumn('intentions', 'heure_messe')) {
                $table->dropColumn('heure_messe');
            }
        });
    }
};
