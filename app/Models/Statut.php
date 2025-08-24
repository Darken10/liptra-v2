<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Statut extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function compagnies(): HasMany
    {
        return $this->hasMany(Compagnie::class);
    }

    public function gares(): HasMany
    {
        return $this->hasMany(Gare::class);
    }

    public function voyages(): HasMany
    {
        return $this->hasMany(Voyage::class);
    }
}
