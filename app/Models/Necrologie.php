<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Necrologie extends Model
{
    use SoftDeletes;

    protected $table = 'necrologies';

    protected $fillable = [
        'nom_complet',
        'slug',
        'photo',
        'date_naissance',
        'date_deces',
        'lieu_deces',
        'famille',
        'annonce',
        'programme',
        'date_obseques',
        'lieu_obseques',
        'contact',
        'statut',
        'user_id',
        'validated_by',
        'validated_at',
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'date_deces' => 'date',
        'date_obseques' => 'date',
        'validated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function validateur()
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function scopePublie($query)
    {
        return $query->where('statut', 'publie');
    }

    public function scopeEnAttente($query)
    {
        return $query->where('statut', 'en_attente');
    }

    /** Âge au décès, si la date de naissance est connue. */
    public function getAgeAttribute(): ?int
    {
        if (! $this->date_naissance || ! $this->date_deces) {
            return null;
        }

        return (int) floor($this->date_naissance->diffInYears($this->date_deces));
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? asset($this->photo) : null;
    }
}
