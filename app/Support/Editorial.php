<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

/**
 * Règles du circuit de validation éditoriale.
 *
 * Seul le « Responsable éditorial » peut publier (valider) un contenu public.
 * Quand un autre utilisateur demande la publication, le contenu passe
 * « en attente de validation ».
 */
class Editorial
{
    public const EN_ATTENTE = 'en_attente';
    public const PUBLIE = 'publie';

    public static function canPublish(?User $user = null): bool
    {
        $user ??= Auth::user();

        return $user instanceof User && $user->canPublish();
    }

    /**
     * Transforme le statut demandé selon les droits de l'utilisateur.
     */
    public static function resolveStatut(string $requested, ?User $user = null): string
    {
        if ($requested === self::PUBLIE && ! self::canPublish($user)) {
            return self::EN_ATTENTE;
        }

        return $requested;
    }

    /**
     * Données à enregistrer avec le statut (trace de la validation).
     */
    public static function statutPayload(string $requested, ?User $user = null): array
    {
        $user ??= Auth::user();
        $statut = self::resolveStatut($requested, $user);

        if ($statut === self::PUBLIE) {
            return ['statut' => $statut, 'validated_by' => $user?->id, 'validated_at' => now()];
        }

        return ['statut' => $statut, 'validated_by' => null, 'validated_at' => null];
    }

    public static function label(?string $statut): string
    {
        return match ($statut) {
            'publie' => 'Publié',
            'en_attente' => 'En attente de validation',
            'archive' => 'Archivé',
            default => 'Brouillon',
        };
    }
}
