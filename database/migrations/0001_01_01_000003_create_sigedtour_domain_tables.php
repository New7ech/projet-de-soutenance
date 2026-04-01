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
        Schema::create('formulaires', function (Blueprint $table) {
            $table->id();
            $table->foreignId('compagnie_id')->nullable()->constrained('compagnies')->cascadeOnDelete();
            $table->foreignId('users_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('trimestre')->nullable();
            $table->timestamps();
        });

        Schema::create('mensuels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('compagnie_id')->nullable()->constrained('compagnies')->cascadeOnDelete();
            $table->foreignId('formulaire_id')->nullable()->constrained('formulaires')->cascadeOnDelete();
            $table->foreignId('users_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('trimestre')->nullable();
            $table->string('mois')->nullable();
            $table->timestamps();
        });

        Schema::create('formulairebars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('compagnie_id')->nullable()->constrained('compagnies')->cascadeOnDelete();
            $table->foreignId('users_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('trimestre')->nullable();
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignId('compagnie_id')->nullable()->constrained('compagnies')->cascadeOnDelete();
            $table->foreignId('mensuels_id')->nullable()->constrained('mensuels')->nullOnDelete();
            $table->foreignId('formulairebars_id')->nullable()->constrained('formulairebars')->nullOnDelete();
            $table->string('notifiable_type')->nullable();
            $table->unsignedBigInteger('notifiable_id')->nullable();
            $table->text('data')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->index(['notifiable_type', 'notifiable_id']);
        });

        Schema::create('activite', function (Blueprint $table) {
            $table->id();
            $table->foreignId('formulaire_id')->nullable()->constrained('formulaires')->cascadeOnDelete();
            $table->foreignId('mensuels_id')->nullable()->constrained('mensuels')->cascadeOnDelete();
            $table->foreignId('users_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignId('compagnie_id')->nullable()->constrained('compagnies')->cascadeOnDelete();
            $table->string('trimestre')->nullable();
            $table->string('mois')->nullable();
            $table->integer('nb_circuits_etat_m1')->nullable();
            $table->integer('volume_conference')->nullable();
            $table->integer('chiffre_conference')->nullable();
            $table->integer('volume_reservation')->nullable();
            $table->integer('chiffre_reservation')->nullable();
            $table->integer('volume_location')->nullable();
            $table->integer('chiffre_location')->nullable();
            $table->integer('volume_pelerinage')->nullable();
            $table->integer('chiffre_pelerinage')->nullable();
            $table->integer('volume_colonie')->nullable();
            $table->integer('chiffre_colonie')->nullable();
            $table->integer('volume_billetterie')->nullable();
            $table->integer('chiffre_billetterie')->nullable();
            $table->integer('volume_autres')->nullable();
            $table->integer('chiffre_autres')->nullable();
            $table->timestamps();
        });

        Schema::create('barometres', function (Blueprint $table) {
            $table->id();
            $table->foreignId('compagnie_id')->nullable()->constrained('compagnies')->cascadeOnDelete();
            $table->foreignId('formulaire_id')->nullable()->constrained('formulaires')->cascadeOnDelete();
            $table->foreignId('formulairebars_id')->nullable()->constrained('formulairebars')->cascadeOnDelete();
            $table->foreignId('users_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('trimestre')->nullable();
            $table->string('mois')->nullable();
            $table->integer('billetterie_nombre')->nullable();
            $table->double('billetterie_ca')->nullable();
            $table->integer('circuit_nombre')->nullable();
            $table->double('circuit_ca')->nullable();
            $table->double('activites_connexes_ca')->nullable();
            $table->string('prevision_climat_affaires')->nullable();
            $table->string('prevision_ca_global')->nullable();
            $table->string('prevision_emplois')->nullable();
            $table->string('sondage_climat_affaires')->nullable();
            $table->string('sondage_nombre_billets')->nullable();
            $table->string('sondage_ca_billetterie')->nullable();
            $table->string('sondage_nombre_circuits')->nullable();
            $table->string('sondage_ca_circuits')->nullable();
            $table->string('sondage_nombre_emplois')->nullable();
            $table->string('facteurs_positifs')->nullable();
            $table->string('facteurs_negatifs')->nullable();
            $table->timestamps();
        });

        Schema::create('billetsaeriennes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('formulaire_id')->nullable()->constrained('formulaires')->cascadeOnDelete();
            $table->foreignId('mensuels_id')->nullable()->constrained('mensuels')->cascadeOnDelete();
            $table->foreignId('users_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignId('compagnie_id')->nullable()->constrained('compagnies')->cascadeOnDelete();
            $table->string('trimestre')->nullable();
            $table->string('mois')->nullable();
            $table->integer('bil_bf')->nullable();
            $table->integer('bil_fr')->nullable();
            $table->integer('bil_sar')->nullable();
            $table->integer('bil_ivr')->nullable();
            $table->integer('bil_tun')->nullable();
            $table->integer('bil_colm')->nullable();
            $table->integer('bil_roy')->nullable();
            $table->integer('bil_etio')->nullable();
            $table->integer('bil_alg')->nullable();
            $table->integer('bil_tur')->nullable();
            $table->integer('bil_ask')->nullable();
            $table->integer('bil_bru')->nullable();
            $table->integer('bil_autr')->nullable();
            $table->timestamps();
        });

        Schema::create('nbbilletdests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('formulaire_id')->nullable()->constrained('formulaires')->cascadeOnDelete();
            $table->foreignId('mensuels_id')->nullable()->constrained('mensuels')->cascadeOnDelete();
            $table->foreignId('users_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignId('compagnie_id')->nullable()->constrained('compagnies')->cascadeOnDelete();
            $table->string('trimestre')->nullable();
            $table->string('mois')->nullable();
            $table->integer('iata_erop')->nullable();
            $table->integer('iata_asi')->nullable();
            $table->integer('iata_afr')->nullable();
            $table->integer('iata_amrq')->nullable();
            $table->integer('autr_erop')->nullable();
            $table->integer('autr_asi')->nullable();
            $table->integer('autr_afr')->nullable();
            $table->integer('autr_amrq')->nullable();
            $table->timestamps();
        });

        Schema::create('cacircuits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('formulaire_id')->nullable()->constrained('formulaires')->cascadeOnDelete();
            $table->foreignId('mensuels_id')->nullable()->constrained('mensuels')->cascadeOnDelete();
            $table->foreignId('users_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignId('compagnie_id')->nullable()->constrained('compagnies')->cascadeOnDelete();
            $table->string('trimestre')->nullable();
            $table->string('mois')->nullable();
            $table->double('cur_etat_m1')->nullable();
            $table->double('ca_cur_int_etat')->nullable();
            $table->double('ca_cur_int')->nullable();
            $table->double('ca_cur_excu')->nullable();
            $table->timestamps();
        });

        Schema::create('cabilletteries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('formulaire_id')->nullable()->constrained('formulaires')->cascadeOnDelete();
            $table->foreignId('mensuels_id')->nullable()->constrained('mensuels')->cascadeOnDelete();
            $table->foreignId('users_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignId('compagnie_id')->nullable()->constrained('compagnies')->cascadeOnDelete();
            $table->string('trimestre')->nullable();
            $table->string('mois')->nullable();
            $table->integer('ca_bil_iata')->nullable();
            $table->integer('ca_bil_otr')->nullable();
            $table->timestamps();
        });

        Schema::create('emplois', function (Blueprint $table) {
            $table->id();
            $table->foreignId('formulaire_id')->nullable()->constrained('formulaires')->cascadeOnDelete();
            $table->foreignId('mensuels_id')->nullable()->constrained('mensuels')->cascadeOnDelete();
            $table->foreignId('users_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignId('compagnie_id')->nullable()->constrained('compagnies')->cascadeOnDelete();
            $table->string('trimestre')->nullable();
            $table->string('mois')->nullable();
            $table->integer('cadrsup_nat_hom')->nullable();
            $table->integer('cadrsup_nat_fem')->nullable();
            $table->integer('cadrsup_otrnat_hom')->nullable();
            $table->integer('cadrsup_otrnat_fem')->nullable();
            $table->integer('cadrmoy_nat_hom')->nullable();
            $table->integer('cadrmoy_nat_fem')->nullable();
            $table->integer('cadrmoy_otrnat_hom')->nullable();
            $table->integer('cadrmoy_otrnat_fem')->nullable();
            $table->integer('emp_nat_hom')->nullable();
            $table->integer('emp_nat_fem')->nullable();
            $table->integer('emp_otrnat_hom')->nullable();
            $table->integer('emp_otrnat_fem')->nullable();
            $table->integer('man_nat_hom')->nullable();
            $table->integer('man_nat_fem')->nullable();
            $table->integer('man_otrnat_hom')->nullable();
            $table->integer('man_otrnat_fem')->nullable();
            $table->integer('tem_nat_hom')->nullable();
            $table->integer('tem_nat_fem')->nullable();
            $table->integer('tem_otrnat_hom')->nullable();
            $table->integer('tem_otrnat_fem')->nullable();
            $table->timestamps();
        });

        Schema::create('vactivites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('formulaire_id')->nullable()->constrained('formulaires')->cascadeOnDelete();
            $table->foreignId('mensuels_id')->nullable()->constrained('mensuels')->cascadeOnDelete();
            $table->foreignId('users_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignId('compagnie_id')->nullable()->constrained('compagnies')->cascadeOnDelete();
            $table->string('trimestre')->nullable();
            $table->string('mois')->nullable();
            $table->integer('nbcir_int_etat')->nullable();
            $table->integer('nbtour_int_etat')->nullable();
            $table->integer('nbcir_intrn')->nullable();
            $table->integer('nbtour_intrn')->nullable();
            $table->integer('nbexcs_exc')->nullable();
            $table->integer('nbexcst_exc')->nullable();
            $table->timestamps();
        });

        Schema::create('zones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('formulaire_id')->nullable()->constrained('formulaires')->cascadeOnDelete();
            $table->foreignId('mensuels_id')->nullable()->constrained('mensuels')->cascadeOnDelete();
            $table->foreignId('users_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignId('compagnie_id')->nullable()->constrained('compagnies')->cascadeOnDelete();
            $table->string('trimestre')->nullable();
            $table->string('mois')->nullable();
            $table->integer('cur_intr_etat_resi_nat')->nullable();
            $table->integer('cur_intr_etat_resi_exp')->nullable();
            $table->integer('cur_intr_etat_nonresi_bf')->nullable();
            $table->integer('cur_intr_etat_nonresi_afr')->nullable();
            $table->integer('cur_intr_etat_nonresi_amrq')->nullable();
            $table->integer('cur_intr_etat_nonresi_asi')->nullable();
            $table->integer('cur_intr_etat_nonresi_erop')->nullable();
            $table->integer('cur_intr_etat_otr')->nullable();
            $table->integer('cur_intr_resi_nat')->nullable();
            $table->integer('cur_intr_resi_exp')->nullable();
            $table->integer('cur_intr_nonresi_bf')->nullable();
            $table->integer('cur_intr_nonresi_afr')->nullable();
            $table->integer('cur_intr_nonresi_amrq')->nullable();
            $table->integer('cur_intr_nonresi_asi')->nullable();
            $table->integer('cur_intr_nonresi_erop')->nullable();
            $table->integer('cur_intr_otr')->nullable();
            $table->integer('cur_exct_resi_nat')->nullable();
            $table->integer('cur_exct_resi_exp')->nullable();
            $table->integer('cur_exct_nonresi_bf')->nullable();
            $table->integer('cur_exct_nonresi_afr')->nullable();
            $table->integer('cur_exct_nonresi_amrq')->nullable();
            $table->integer('cur_exct_nonresi_asi')->nullable();
            $table->integer('cur_exct_nonresi_erop')->nullable();
            $table->integer('cur_exct_otr')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('zones');
        Schema::dropIfExists('vactivites');
        Schema::dropIfExists('emplois');
        Schema::dropIfExists('cabilletteries');
        Schema::dropIfExists('cacircuits');
        Schema::dropIfExists('nbbilletdests');
        Schema::dropIfExists('billetsaeriennes');
        Schema::dropIfExists('barometres');
        Schema::dropIfExists('activite');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('formulairebars');
        Schema::dropIfExists('mensuels');
        Schema::dropIfExists('formulaires');
    }
};
