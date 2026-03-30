<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Apprenant extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être assignés massivement.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'niveau_etudes',
        'date_naissance',
        'telephone',
        'adresse',
        'statut',
        'photo_profil',
    ];

    /**
     * Récupérer l'utilisateur associé à cet apprenant.
     * (Relation One-to-One inverse)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Optionnel : Formater la date de naissance automatiquement
     */
    protected $casts = [
        'date_naissance' => 'date',
    ];
}