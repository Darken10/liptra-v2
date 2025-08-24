<?php

namespace App\Models;

use App\Enums\StatutVoyageInstance;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VoyageInstance extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'depart_at',
        'arrive_at',
        'statut',
        'nb_place_total',
        'nb_place_dispo',
        'voyage_id',
        'care_id',
        'created_by',
        'numero',
    ];

    protected $casts = [
        'date' => 'date',
        'depart_at' => 'datetime',
        'arrive_at' => 'datetime',
        'statut' => StatutVoyageInstance::class,
    ];

    public function voyage(): BelongsTo
    {
        return $this->belongsTo(Voyage::class);
    }

    public function care(): BelongsTo
    {
        return $this->belongsTo(Care::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function places(): HasMany
    {
        return $this->hasMany(Place::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }
}
