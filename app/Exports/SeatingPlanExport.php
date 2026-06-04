<?php

namespace App\Exports;

use App\Models\GalaEdition;
use App\Models\GalaTable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class SeatingPlanExport implements FromCollection, WithHeadings, WithTitle
{
    public function collection()
    {
        $edition = GalaEdition::current();

        $tables = GalaTable::where('edition_id', $edition->id)
            ->with('registrants.category')
            ->orderBy('numero')
            ->get();

        $rows = collect();

        foreach ($tables as $table) {
            if ($table->registrants->isEmpty()) {
                $rows->push([
                    'Table ' . $table->numero,
                    '',
                    '',
                    '',
                    '0/' . $edition->places_par_table,
                ]);
            } else {
                foreach ($table->registrants as $i => $reg) {
                    $rows->push([
                        $i === 0 ? 'Table ' . $table->numero : '',
                        $reg->nom,
                        $reg->prenom,
                        $reg->category->nom ?? '',
                        $i === 0 ? $table->registrants->count() . '/' . $edition->places_par_table : '',
                    ]);
                }
            }
        }

        return $rows;
    }

    public function headings(): array
    {
        return ['Table', 'Nom', 'Prénom', 'Catégorie', 'Occupation'];
    }

    public function title(): string
    {
        return 'Plan de salle';
    }
}
