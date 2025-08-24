<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Classe extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'user_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function conforts(): BelongsToMany
    {
        return $this->belongsToMany(Confort::class, 'classe_confort', 'classe_id', 'confort_id')->withTimestamps();
    }

    public function voyages(): HasMany
    {
        return $this->hasMany(Voyage::class);
    }
}
