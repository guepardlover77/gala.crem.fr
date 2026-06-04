<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\GalaEdition;
use App\Models\GalaTable;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $edition = GalaEdition::create([
            'annee' => 2027,
            'lieu' => 'A definir',
            'nb_tables' => 74,
            'places_par_table' => 9,
        ]);

        $categories = [
            ['nom' => 'Étudiant', 'prix' => 50.00, 'est_gratuit' => false],
            ['nom' => 'Musicien', 'prix' => 35.00, 'est_gratuit' => false],
            ['nom' => 'Invité d\'honneur', 'prix' => 0, 'est_gratuit' => true],
        ];

        foreach ($categories as $cat) {
            Category::create(array_merge($cat, ['edition_id' => $edition->id]));
        }

        for ($i = 1; $i <= $edition->nb_tables; $i++) {
            GalaTable::create([
                'numero' => $i,
                'edition_id' => $edition->id,
            ]);
        }
    }
}
