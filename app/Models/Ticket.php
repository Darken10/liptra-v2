<?php

namespace App\Models;

use App\Enums\StatutTicket;
use App\Enums\TypeTicket;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'code_qr',
        'type',
        'statut',
        'prix',
        'transferable',
        'validated_at',
        'user_id',
        'reservation_id',
        'place_id',
        'voyage_instance_id',
    ];

    protected $casts = [
        'transferable' => 'boolean',
        'validated_at' => 'datetime',
        'type' => TypeTicket::class,
        'statut' => StatutTicket::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function place(): BelongsTo
    {
        return $this->belongsTo(Place::class);
    }

    public function voyageInstance(): BelongsTo
    {
        return $this->belongsTo(VoyageInstance::class);
    }

    public function paiements(): HasMany
    {
        return $this->hasMany(Paiement::class);
    }
}
