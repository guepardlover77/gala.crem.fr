<?php

namespace App\Exports;

use App\Models\GalaEdition;
use App\Models\Registrant;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class DietaryExport implements FromCollection, WithHeadings, WithTitle
{
    public function collection()
    {
        $edition = GalaEdition::current();

        return Registrant::where('edition_id', $edition->id)
            ->whereNotNull('regime_alimentaire')
            ->where('regime_alimentaire', '!=', '')
            ->with('table')
            ->orderBy('regime_alimentaire')
            ->orderBy('nom')
            ->get()
            ->map(fn ($r) => [
                'regime' => $r->regime_alimentaire,
                'nom' => $r->nom,
                'prenom' => $r->prenom,
                'table' => $r->table ? 'Table ' . $r->table->numero : 'Non assigné',
            ]);
    }

    public function headings(): array
    {
        return ['Régime alimentaire', 'Nom', 'Prénom', 'Table'];
    }

    public function title(): string
    {
        return 'Régimes alimentaires';
    }
}
