<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['nom', 'prix', 'est_gratuit', 'edition_id'];

    protected $casts = [
        'prix' => 'decimal:2',
        'est_gratuit' => 'boolean',
    ];

    public function edition(): BelongsTo
    {
        return $this->belongsTo(GalaEdition::class, 'edition_id');
    }

    public function registrants(): HasMany
    {
        return $this->hasMany(Registrant::class);
    }
}
