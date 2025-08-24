<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ville extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'lat',
        'lng',
        'region_id',
    ];

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function gares(): HasMany
    {
        return $this->hasMany(Gare::class);
    }

    public function trajetsDepart(): HasMany
    {
        return $this->hasMany(Trajet::class, 'depart_id');
    }

    public function trajetsArriver(): HasMany
    {
        return $this->hasMany(Trajet::class, 'arriver_id');
    }
}
