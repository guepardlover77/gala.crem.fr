<?php

namespace App\Exports;

use App\Models\GalaEdition;
use App\Models\Registrant;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class RegistrantsExport implements FromQuery, WithHeadings, WithMapping, WithTitle
{
    public function query()
    {
        $edition = GalaEdition::current();

        return Registrant::where('edition_id', $edition->id)
            ->with(['category', 'table', 'shuttleAller', 'shuttleRetour'])
            ->orderBy('nom');
    }

    public function headings(): array
    {
        return ['Nom', 'Prénom', 'Email', 'Catégorie', 'Prix', 'Table', 'Statut paiement', 'Régime alimentaire', 'Navette aller', 'Navette retour'];
    }

    public function map($registrant): array
    {
        return [
            $registrant->nom,
            $registrant->prenom,
            $registrant->email,
            $registrant->category->nom ?? '',
            $registrant->category->prix ?? 0,
            $registrant->table ? 'Table ' . $registrant->table->numero : 'Non assigné',
            match ($registrant->statut_paiement) {
                'paye' => 'Payé',
                'en_attente' => 'En attente',
                'gratuit' => 'Gratuit',
                default => $registrant->statut_paiement,
            },
            $registrant->regime_alimentaire ?? '',
            $registrant->shuttleAller ? $registrant->shuttleAller->horaire : 'Non choisi',
            $registrant->shuttleRetour ? $registrant->shuttleRetour->horaire : 'Non choisi',
        ];
    }

    public function title(): string
    {
        return 'Inscrits';
    }
}
