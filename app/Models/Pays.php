<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pays extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'money',
        'identity_number',
        'iso2',
    ];

    public function regions(): HasMany
    {
        return $this->hasMany(Region::class);
    }
}
