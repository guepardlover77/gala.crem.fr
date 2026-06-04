<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalaEdition;

class DashboardController extends Controller
{
    public function index()
    {
        $edition = GalaEdition::current();

        if (!$edition) {
            return view('admin.no-edition');
        }

        $totalPlaces = $edition->totalPlaces();
        $totalInscrits = $edition->registrants()->count();
        $inscritsAvecTable = $edition->registrants()->whereNotNull('table_id')->count();

        $parCategorie = $edition->registrants()
            ->selectRaw('category_id, count(*) as total')
            ->groupBy('category_id')
            ->with('category')
            ->get()
            ->mapWithKeys(fn ($r) => [$r->category->nom => $r->total]);

        $parStatut = $edition->registrants()
            ->selectRaw('statut_paiement, count(*) as total')
            ->groupBy('statut_paiement')
            ->pluck('total', 'statut_paiement');

        $parRegime = $edition->registrants()
            ->whereNotNull('regime_alimentaire')
            ->where('regime_alimentaire', '!=', '')
            ->selectRaw('regime_alimentaire, count(*) as total')
            ->groupBy('regime_alimentaire')
            ->pluck('total', 'regime_alimentaire');

        $tablesCompletes = $edition->tables()
            ->withCount('registrants')
            ->get()
            ->where('registrants_count', '>=', $edition->places_par_table)
            ->count();

        $tablesPartielles = $edition->tables()
            ->withCount('registrants')
            ->get()
            ->where('registrants_count', '>', 0)
            ->where('registrants_count', '<', $edition->places_par_table)
            ->count();

        $tablesVides = $edition->nb_tables - $tablesCompletes - $tablesPartielles;

        // Stats navettes
        $inscritsAvecNavette = $edition->registrants()->whereNotNull('shuttle_aller_id')->count();
        $shuttles = $edition->shuttles()->get()->map(function ($shuttle) {
            $shuttle->occupees = $shuttle->placesOccupees();
            return $shuttle;
        });

        return view('admin.dashboard', compact(
            'edition', 'totalPlaces', 'totalInscrits', 'inscritsAvecTable',
            'parCategorie', 'parStatut', 'parRegime',
            'tablesCompletes', 'tablesPartielles', 'tablesVides',
            'inscritsAvecNavette', 'shuttles'
        ));
    }
}
