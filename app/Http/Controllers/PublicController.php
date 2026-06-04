<?php

namespace App\Http\Controllers;

use App\Models\GalaEdition;
use App\Models\GalaTable;
use App\Models\Registrant;
use App\Models\Shuttle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicController extends Controller
{
    public function welcome()
    {
        $edition = GalaEdition::current();

        return view('public.welcome', compact('edition'));
    }

    public function identify(Request $request)
    {
        $request->validate([
            'identifiant' => 'required|string|max:6',
            'redirect_to' => 'nullable|in:tables,navettes',
        ]);

        $redirectTo = $request->input('redirect_to', 'tables');
        $edition = GalaEdition::current();

        if ($redirectTo === 'navettes') {
            if (!$edition || !$edition->phase_navettes_ouverte) {
                return back()->with('error', 'Le choix de navette n\'est pas encore ouvert.');
            }
        } else {
            if (!$edition || !$edition->phase_tables_ouverte) {
                return back()->with('error', 'Le choix de table n\'est pas encore ouvert.');
            }
        }

        $identifiant = strtoupper(trim($request->identifiant));

        $registrant = Registrant::where('edition_id', $edition->id)
            ->where('identifiant', $identifiant)
            ->first();

        if (!$registrant) {
            return back()->with('error', 'Aucune inscription trouvee pour cet identifiant.');
        }

        session(['registrant_id' => $registrant->id]);

        return redirect()->route($redirectTo === 'navettes' ? 'public.navettes' : 'public.tables');
    }

    public function tables()
    {
        $registrantId = session('registrant_id');
        if (!$registrantId) {
            return redirect()->route('public.welcome');
        }

        $registrant = Registrant::with('table')->findOrFail($registrantId);
        $edition = $registrant->edition;

        if (!$edition->phase_tables_ouverte) {
            return redirect()->route('public.welcome')->with('error', 'Le choix de table n\'est pas encore ouvert.');
        }

        $tables = $edition->tables()
            ->withCount('registrants')
            ->orderBy('numero')
            ->get()
            ->map(function ($table) use ($edition) {
                $table->places_restantes = $edition->places_par_table - $table->registrants_count;
                return $table;
            });

        return view('public.tables', compact('registrant', 'tables', 'edition'));
    }

    public function chooseTable(Request $request)
    {
        $registrantId = session('registrant_id');
        if (!$registrantId) {
            return redirect()->route('public.welcome');
        }

        $request->validate(['table_id' => 'required|exists:gala_tables,id']);

        $registrant = Registrant::findOrFail($registrantId);
        $edition = $registrant->edition;

        if (!$edition->phase_tables_ouverte) {
            return back()->with('error', 'Le choix de table n\'est pas encore ouvert.');
        }

        $table = GalaTable::findOrFail($request->table_id);

        if ($table->placesRestantes() <= 0 && $registrant->table_id !== $table->id) {
            return back()->with('error', 'Cette table est complète.');
        }

        $registrant->update(['table_id' => $table->id]);

        return redirect()->route('public.confirmation');
    }

    public function confirmation()
    {
        $registrantId = session('registrant_id');
        if (!$registrantId) {
            return redirect()->route('public.welcome');
        }

        $registrant = Registrant::with(['table.registrants'])->findOrFail($registrantId);

        return view('public.confirmation', compact('registrant'));
    }

    public function navettes()
    {
        $registrantId = session('registrant_id');
        if (!$registrantId) {
            return redirect()->route('public.welcome');
        }

        $registrant = Registrant::with(['shuttleAller', 'shuttleRetour'])->findOrFail($registrantId);
        $edition = $registrant->edition;

        if (!$edition->phase_navettes_ouverte) {
            return redirect()->route('public.welcome')->with('error', 'Le choix de navette n\'est pas encore ouvert.');
        }

        $shuttles = $edition->shuttles()->get();

        $shuttlesAller = $shuttles->where('direction', 'aller')->sortBy('horaire')->map(function ($shuttle) {
            $shuttle->occupees = $shuttle->registrantsAller()->count();
            return $shuttle;
        });

        $shuttlesRetour = $shuttles->where('direction', 'retour')->sortBy('horaire')->map(function ($shuttle) {
            $shuttle->occupees = $shuttle->registrantsRetour()->count();
            return $shuttle;
        });

        return view('public.navettes', compact('registrant', 'shuttlesAller', 'shuttlesRetour', 'edition'));
    }

    public function chooseNavettes(Request $request)
    {
        $registrantId = session('registrant_id');
        if (!$registrantId) {
            return redirect()->route('public.welcome');
        }

        $request->validate([
            'shuttle_aller_id' => 'required|exists:shuttles,id',
            'shuttle_retour_id' => 'required|exists:shuttles,id',
        ]);

        $registrant = Registrant::findOrFail($registrantId);
        $edition = $registrant->edition;

        if (!$edition->phase_navettes_ouverte) {
            return back()->with('error', 'Le choix de navette n\'est pas encore ouvert.');
        }

        return DB::transaction(function () use ($request, $registrant) {
            $shuttleAller = Shuttle::lockForUpdate()->findOrFail($request->shuttle_aller_id);
            $shuttleRetour = Shuttle::lockForUpdate()->findOrFail($request->shuttle_retour_id);

            // Vérifier capacité aller
            $occupeesAller = $shuttleAller->registrantsAller()->count();
            if ($occupeesAller >= $shuttleAller->capacite && $registrant->shuttle_aller_id !== $shuttleAller->id) {
                return back()->with('error', 'La navette aller de ' . $shuttleAller->horaire . ' est complète.');
            }

            // Vérifier capacité retour
            $occupeesRetour = $shuttleRetour->registrantsRetour()->count();
            if ($occupeesRetour >= $shuttleRetour->capacite && $registrant->shuttle_retour_id !== $shuttleRetour->id) {
                return back()->with('error', 'La navette retour de ' . $shuttleRetour->horaire . ' est complète.');
            }

            $registrant->update([
                'shuttle_aller_id' => $shuttleAller->id,
                'shuttle_retour_id' => $shuttleRetour->id,
            ]);

            return redirect()->route('public.confirmation-navettes');
        });
    }

    public function confirmationNavettes()
    {
        $registrantId = session('registrant_id');
        if (!$registrantId) {
            return redirect()->route('public.welcome');
        }

        $registrant = Registrant::with(['shuttleAller', 'shuttleRetour'])->findOrFail($registrantId);

        return view('public.confirmation-navettes', compact('registrant'));
    }
}
