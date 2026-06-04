<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shuttle extends Model
{
    protected $fillable = [
        'edition_id', 'direction', 'horaire', 'capacite',
    ];

    public function edition(): BelongsTo
    {
        return $this->belongsTo(GalaEdition::class, 'edition_id');
    }

    public function registrantsAller(): HasMany
    {
        return $this->hasMany(Registrant::class, 'shuttle_aller_id');
    }

    public function registrantsRetour(): HasMany
    {
        return $this->hasMany(Registrant::class, 'shuttle_retour_id');
    }

    public function placesOccupees(): int
    {
        if ($this->direction === 'aller') {
            return $this->registrantsAller()->count();
        }

        return $this->registrantsRetour()->count();
    }

    public function placesRestantes(): int
    {
        return $this->capacite - $this->placesOccupees();
    }
}
