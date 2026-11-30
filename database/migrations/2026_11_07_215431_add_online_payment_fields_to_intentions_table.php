<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('intentions', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->change();
            $table->string('email')->nullable()->after('telephone');
            $table->string('origine')->default('guichet')->after('statut'); // guichet ou en_ligne
            $table->string('paiement_statut')->default('non_requis')->after('origine'); // non_requis, en_attente, paye, echoue, annule
            $table->string('paiement_reference')->nullable()->after('paiement_statut');
            $table->string('paiement_methode')->nullable()->after('paiement_reference');
            $table->string('paiement_id')->nullable()->after('paiement_methode');
            $table->json('paiement_payload')->nullable()->after('paiement_id');
            $table->string('recu_token', 64)->nullable()->unique()->after('recu_numero');
        });
    }

    public function down(): void
    {
        Schema::table('intentions', function (Blueprint $table) {
            $table->dropColumn([
                'email',
                'origine',
                'paiement_statut',
                'paiement_reference',
                'paiement_methode',
                'paiement_id',
                'paiement_payload',
                'recu_token',
            ]);
        });
    }
};
