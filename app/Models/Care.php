<?php

namespace App\Models;

use App\Enums\StatutCare;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Care extends Model
{
    use HasFactory;

    protected $fillable = [
        'immatrculation',
        'number_place',
        'statut',
        'etat',
        'image_uri',
        'compagnie_id',
        'numero',
    ];

    protected $casts = [
        'statut' => StatutCare::class,
    ];

    public function compagnie(): BelongsTo
    {
        return $this->belongsTo(Compagnie::class);
    }

    public function instances(): HasMany
    {
        return $this->hasMany(VoyageInstance::class);
    }
}
