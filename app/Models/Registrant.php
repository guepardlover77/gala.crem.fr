<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Registrant extends Model
{
    protected $fillable = [
        'prenom', 'nom', 'email', 'regime_alimentaire', 'allergies',
        'category_id', 'statut_paiement', 'mode_paiement',
        'table_id', 'edition_id', 'identifiant',
        'shuttle_aller_id', 'shuttle_retour_id',
    ];

    public static function generateIdentifiant(): string
    {
        do {
            $id = strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
        } while (self::where('identifiant', $id)->exists());

        return $id;
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function table(): BelongsTo
    {
        return $this->belongsTo(GalaTable::class, 'table_id');
    }

    public function edition(): BelongsTo
    {
        return $this->belongsTo(GalaEdition::class, 'edition_id');
    }

    public function shuttleAller(): BelongsTo
    {
        return $this->belongsTo(Shuttle::class, 'shuttle_aller_id');
    }

    public function shuttleRetour(): BelongsTo
    {
        return $this->belongsTo(Shuttle::class, 'shuttle_retour_id');
    }

    public function nomComplet(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }
}
