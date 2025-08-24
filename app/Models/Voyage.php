<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Voyage extends Model
{
    use HasFactory;

    protected $fillable = [
        'heure',
        'prix',
        'prix_aller_retour',
        'is_quotidient',
        'temps',
        'days',
        'trajet_id',
        'user_id',
        'compagnie_id',
        'classe_id',
        'depart_id',
        'arrive_id',
        'statut_id',
        'nb_pace',
    ];

    protected $casts = [
        'days' => 'array',
        'is_quotidient' => 'boolean',
    ];

    public function trajet(): BelongsTo
    {
        return $this->belongsTo(Trajet::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function compagnie(): BelongsTo
    {
        return $this->belongsTo(Compagnie::class);
    }

    public function classe(): BelongsTo
    {
        return $this->belongsTo(Classe::class);
    }

    public function depart(): BelongsTo
    {
        return $this->belongsTo(Gare::class, 'depart_id');
    }

    public function arrive(): BelongsTo
    {
        return $this->belongsTo(Gare::class, 'arrive_id');
    }

    public function statut(): BelongsTo
    {
        return $this->belongsTo(Statut::class);
    }

    public function instances(): HasMany
    {
        return $this->hasMany(VoyageInstance::class);
    }
}
