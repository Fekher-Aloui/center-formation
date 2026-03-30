<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Formateur extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être assignés en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'specialite',
        'bio',
        'telephone',
        'photo_profil',
        'statut', // ex: 'actif', 'externe', 'suspendu'
    ];

    /**
     * Récupérer l'utilisateur associé au formateur.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Récupérer les sessions de formation animées par ce formateur.
     * (Si tu as une table sessions avec une colonne formateur_id)
     */
    public function sessions(): HasMany
    {
        return $this->hasMany(Session::class);
    }
}