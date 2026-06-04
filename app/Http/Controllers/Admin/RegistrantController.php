<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\GalaEdition;
use App\Models\GalaTable;
use App\Models\Registrant;
use Illuminate\Http\Request;

class RegistrantController extends Controller
{
    private function currentEdition(): GalaEdition
    {
        return GalaEdition::current();
    }

    public function index(Request $request)
    {
        $edition = $this->currentEdition();

        $query = $edition->registrants()->with(['category', 'table']);

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($categoryId = $request->get('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($statut = $request->get('statut_paiement')) {
            $query->where('statut_paiement', $statut);
        }

        if ($request->get('sans_table')) {
            $query->whereNull('table_id');
        }

        $registrants = $query->orderBy('nom')->paginate(50)->withQueryString();
        $categories = $edition->categories;

        return view('admin.registrants.index', compact('registrants', 'categories', 'edition'));
    }

    public function create()
    {
        $edition = $this->currentEdition();
        $categories = $edition->categories;
        $tables = $edition->tables()->withCount('registrants')->orderBy('numero')->get();

        return view('admin.registrants.create', compact('categories', 'tables', 'edition'));
    }

    public function store(Request $request)
    {
        $edition = $this->currentEdition();

        $validated = $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'regime_alimentaire' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'statut_paiement' => 'required|in:paye,en_attente,gratuit',
            'table_id' => 'nullable|exists:gala_tables,id',
        ]);

        if ($validated['table_id']) {
            $table = GalaTable::findOrFail($validated['table_id']);
            if ($table->placesRestantes() <= 0) {
                return back()->withInput()->with('error', 'Cette table est complète.');
            }
        }

        $validated['edition_id'] = $edition->id;

        Registrant::create($validated);

        return redirect()->route('admin.registrants.index')->with('success', 'Inscrit ajouté avec succès.');
    }

    public function edit(Registrant $registrant)
    {
        $edition = $this->currentEdition();
        $categories = $edition->categories;
        $tables = $edition->tables()->withCount('registrants')->orderBy('numero')->get();

        return view('admin.registrants.edit', compact('registrant', 'categories', 'tables', 'edition'));
    }

    public function update(Request $request, Registrant $registrant)
    {
        $validated = $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'regime_alimentaire' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'statut_paiement' => 'required|in:paye,en_attente,gratuit',
            'table_id' => 'nullable|exists:gala_tables,id',
        ]);

        if ($validated['table_id'] && $validated['table_id'] != $registrant->table_id) {
            $table = GalaTable::findOrFail($validated['table_id']);
            if ($table->placesRestantes() <= 0) {
                return back()->withInput()->with('error', 'Cette table est complète.');
            }
        }

        $registrant->update($validated);

        return redirect()->route('admin.registrants.index')->with('success', 'Inscrit modifié avec succès.');
    }

    public function destroy(Registrant $registrant)
    {
        $registrant->delete();

        return redirect()->route('admin.registrants.index')->with('success', 'Inscrit supprimé.');
    }
}
