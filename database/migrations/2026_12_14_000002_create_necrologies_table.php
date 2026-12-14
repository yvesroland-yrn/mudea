<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Module Nécrologie : avis de décès publiés sur le site.
 * Même circuit de validation que les actualités (Responsable éditorial).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('necrologies', function (Blueprint $table) {
            $table->id();
            $table->string('nom_complet');
            $table->string('slug')->unique();
            $table->string('photo')->nullable();
            $table->date('date_naissance')->nullable();
            $table->date('date_deces');
            $table->string('lieu_deces')->nullable();
            $table->string('famille')->nullable();
            $table->text('annonce');
            $table->text('programme')->nullable();
            $table->date('date_obseques')->nullable();
            $table->string('lieu_obseques')->nullable();
            $table->string('contact')->nullable();
            $table->enum('statut', ['brouillon', 'en_attente', 'publie', 'archive'])->default('brouillon');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('validated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('validated_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('necrologies');
    }
};
