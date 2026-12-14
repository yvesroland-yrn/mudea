<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Rôle « Responsable éditorial » + circuit de validation des actualités.
 *
 * - users.role accepte désormais « responsable_editorial »
 * - actualites.statut accepte « en_attente » (soumis à validation)
 * - actualites garde la trace de qui a validé et quand
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'moderateur', 'responsable_editorial', 'membre'])
                ->default('membre')
                ->change();
        });

        Schema::table('actualites', function (Blueprint $table) {
            $table->enum('statut', ['brouillon', 'en_attente', 'publie', 'archive'])
                ->default('brouillon')
                ->change();
            $table->foreignId('validated_by')->nullable()->after('user_id')
                ->constrained('users')->nullOnDelete();
            $table->timestamp('validated_at')->nullable()->after('validated_by');
        });
    }

    public function down(): void
    {
        Schema::table('actualites', function (Blueprint $table) {
            $table->dropConstrainedForeignId('validated_by');
            $table->dropColumn('validated_at');
        });

        \Illuminate\Support\Facades\DB::table('actualites')
            ->where('statut', 'en_attente')->update(['statut' => 'brouillon']);
        \Illuminate\Support\Facades\DB::table('users')
            ->where('role', 'responsable_editorial')->update(['role' => 'moderateur']);

        Schema::table('actualites', function (Blueprint $table) {
            $table->enum('statut', ['publie', 'brouillon', 'archive'])->default('brouillon')->change();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'moderateur', 'membre'])->default('membre')->change();
        });
    }
};
