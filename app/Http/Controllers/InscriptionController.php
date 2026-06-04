<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\GalaEdition;
use App\Models\Registrant;
use Illuminate\Http\Request;

class InscriptionController extends Controller
{
    private function currentEdition(): GalaEdition
    {
        return GalaEdition::current();
    }

    public function index(Request $request)
    {
        $edition = $this->currentEdition();

        $query = $edition->registrants()->with('category');

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%")
                  ->orWhere('identifiant', 'like', "%{$search}%");
            });
        }

        $registrants = $query->orderByDesc('created_at')->paginate(50)->withQueryString();
        $totalInscrits = $edition->registrants()->count();
        $totalPlaces = $edition->totalPlaces();

        return view('inscription.index', compact('registrants', 'edition', 'totalInscrits', 'totalPlaces'));
    }

    public function create()
    {
        $edition = $this->currentEdition();
        $categories = $edition->categories;

        return view('inscription.create', compact('categories', 'edition'));
    }

    public function store(Request $request)
    {
        $edition = $this->currentEdition();

        $validated = $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'regime_alimentaire' => 'required|string|max:255',
            'allergies' => 'nullable|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'mode_paiement' => 'required|in:especes,cheque,cb',
        ]);

        $category = Category::findOrFail($validated['category_id']);

        $registrant = Registrant::create([
            'prenom' => $validated['prenom'],
            'nom' => $validated['nom'],
            'email' => $validated['email'] ?? '',
            'regime_alimentaire' => $validated['regime_alimentaire'],
            'allergies' => $validated['allergies'],
            'category_id' => $validated['category_id'],
            'statut_paiement' => $category->est_gratuit ? 'gratuit' : 'paye',
            'mode_paiement' => $category->est_gratuit ? null : $validated['mode_paiement'],
            'edition_id' => $edition->id,
            'identifiant' => Registrant::generateIdentifiant(),
        ]);

        return redirect()->route('inscription.show', $registrant)
            ->with('success', 'Inscription enregistree.');
    }

    public function show(Registrant $registrant)
    {
        return view('inscription.show', compact('registrant'));
    }

    public function edit(Registrant $registrant)
    {
        $edition = $this->currentEdition();
        $categories = $edition->categories;

        return view('inscription.edit', compact('registrant', 'categories', 'edition'));
    }

    public function update(Request $request, Registrant $registrant)
    {
        $validated = $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'regime_alimentaire' => 'required|string|max:255',
            'allergies' => 'nullable|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'mode_paiement' => 'required|in:especes,cheque,cb',
        ]);

        $category = Category::findOrFail($validated['category_id']);
        $validated['statut_paiement'] = $category->est_gratuit ? 'gratuit' : 'paye';
        $validated['email'] = $validated['email'] ?? '';

        $registrant->update($validated);

        return redirect()->route('inscription.index')
            ->with('success', 'Inscription modifiee.');
    }

    public function destroy(Registrant $registrant)
    {
        $registrant->delete();

        return redirect()->route('inscription.index')
            ->with('success', 'Inscription supprimee.');
    }
}
