<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GalaTable extends Model
{
    protected $table = 'gala_tables';

    protected $fillable = ['numero', 'edition_id'];

    public function edition(): BelongsTo
    {
        return $this->belongsTo(GalaEdition::class, 'edition_id');
    }

    public function registrants(): HasMany
    {
        return $this->hasMany(Registrant::class, 'table_id');
    }

    public function placesRestantes(): int
    {
        return $this->edition->places_par_table - $this->registrants()->count();
    }
}
