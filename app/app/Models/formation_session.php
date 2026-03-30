<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class FormationSession extends Pivot
{
    /**
     * Indique si les IDs sont auto-incrémentés.
     * (Souvent faux pour une table pivot pure)
     */
    public $incrementing = true;

    /**
     * Les attributs qui peuvent être assignés massivement.
     */
    protected $fillable = [
        'formation_id',
        'session_id',
        'ordre', // Optionnel : pour trier les formations dans une session
        'intervenant_id', // Optionnel : si un formateur spécifique gère cette partie
    ];

    /**
     * Relation vers la formation
     */
    public function formation()
    {
        return $this->belongsTo(Formation::class);
    }

    /**
     * Relation vers la session
     */
    public function session()
    {
        return $this->belongsTo(Session::class);
    }
}