<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GalaEdition extends Model
{
    protected $fillable = [
        'annee', 'date', 'lieu', 'nb_tables', 'places_par_table',
        'phase_inscription_ouverte', 'phase_tables_ouverte',
        'phase_navettes_ouverte',
    ];

    protected $casts = [
        'date' => 'date',
        'phase_inscription_ouverte' => 'boolean',
        'phase_tables_ouverte' => 'boolean',
        'phase_navettes_ouverte' => 'boolean',
    ];

    public function registrants(): HasMany
    {
        return $this->hasMany(Registrant::class, 'edition_id');
    }

    public function tables(): HasMany
    {
        return $this->hasMany(GalaTable::class, 'edition_id');
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class, 'edition_id');
    }

    public function shuttles(): HasMany
    {
        return $this->hasMany(Shuttle::class, 'edition_id');
    }

    public function shuttlesAller()
    {
        return $this->shuttles()->where('direction', 'aller')->orderBy('horaire');
    }

    public function shuttlesRetour()
    {
        return $this->shuttles()->where('direction', 'retour')->orderBy('horaire');
    }

    public function scopeCurrent($query)
    {
        return $query->orderByDesc('annee')->first();
    }

    public function totalPlaces(): int
    {
        return $this->nb_tables * $this->places_par_table;
    }
}
