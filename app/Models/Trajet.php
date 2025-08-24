<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trajet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'depart_id',
        'arriver_id',
        'distance',
        'temps',
        'etat',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function depart(): BelongsTo
    {
        return $this->belongsTo(Ville::class, 'depart_id');
    }

    public function arriver(): BelongsTo
    {
        return $this->belongsTo(Ville::class, 'arriver_id');
    }

    public function voyages(): HasMany
    {
        return $this->hasMany(Voyage::class);
    }
}
