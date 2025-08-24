<?php

namespace App\Models;

use App\Enums\MoyenPayment;
use App\Enums\StatutPayement;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Paiement extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference',
        'provider',
        'moyen',
        'statut',
        'montant',
        'currency',
        'meta',
        'paid_at',
        'user_id',
        'reservation_id',
        'ticket_id',
        'voyage_instance_id',
    ];

    protected $casts = [
        'moyen' => MoyenPayment::class,
        'statut' => StatutPayement::class,
        'meta' => 'array',
        'paid_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function voyageInstance(): BelongsTo
    {
        return $this->belongsTo(VoyageInstance::class);
    }
}
