<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gare extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'lng',
        'lat',
        'ville_id',
        'statut_id',
        'user_id',
        'compagnie_id',
    ];

    public function ville(): BelongsTo
    {
        return $this->belongsTo(Ville::class);
    }

    public function statut(): BelongsTo
    {
        return $this->belongsTo(Statut::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function compagnie(): BelongsTo
    {
        return $this->belongsTo(Compagnie::class);
    }

    public function voyagesDepart(): HasMany
    {
        return $this->hasMany(Voyage::class, 'depart_id');
    }

    public function voyagesArrive(): HasMany
    {
        return $this->hasMany(Voyage::class, 'arrive_id');
    }
}
