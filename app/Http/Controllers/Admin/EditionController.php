<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\GalaEdition;
use App\Models\GalaTable;
use App\Models\Shuttle;
use Illuminate\Http\Request;

class EditionController extends Controller
{
    public function edit()
    {
        $edition = GalaEdition::current();
        $categories = $edition->categories;

        return view('admin.edition.edit', compact('edition', 'categories'));
    }

    public function update(Request $request)
    {
        $edition = GalaEdition::current();

        $validated = $request->validate([
            'date' => 'nullable|date',
            'lieu' => 'nullable|string|max:255',
            'nb_tables' => 'required|integer|min:1',
            'places_par_table' => 'required|integer|min:1',
            'phase_inscription_ouverte' => 'boolean',
            'phase_tables_ouverte' => 'boolean',
            'phase_navettes_ouverte' => 'boolean',
        ]);

        $validated['phase_inscription_ouverte'] = $request->boolean('phase_inscription_ouverte');
        $validated['phase_tables_ouverte'] = $request->boolean('phase_tables_ouverte');
        $validated['phase_navettes_ouverte'] = $request->boolean('phase_navettes_ouverte');

        $oldNbTables = $edition->nb_tables;
        $edition->update($validated);

        // Ajuster le nombre de tables si changé
        if ($validated['nb_tables'] > $oldNbTables) {
            for ($i = $oldNbTables + 1; $i <= $validated['nb_tables']; $i++) {
                GalaTable::firstOrCreate([
                    'numero' => $i,
                    'edition_id' => $edition->id,
                ]);
            }
        }

        // Auto-seed navettes si la phase est activée et qu'il n'y en a pas encore
        if ($validated['phase_navettes_ouverte'] && $edition->shuttles()->count() === 0) {
            $navettes = [
                ['direction' => 'aller', 'horaire' => '17h'],
                ['direction' => 'aller', 'horaire' => '18h'],
                ['direction' => 'aller', 'horaire' => '19h'],
                ['direction' => 'retour', 'horaire' => '1h'],
                ['direction' => 'retour', 'horaire' => '2h'],
                ['direction' => 'retour', 'horaire' => '3h'],
            ];
            foreach ($navettes as $navette) {
                Shuttle::create(array_merge($navette, [
                    'edition_id' => $edition->id,
                    'capacite' => 100,
                ]));
            }
        }

        return back()->with('success', 'Édition mise à jour.');
    }

    public function storeCategory(Request $request)
    {
        $edition = GalaEdition::current();

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prix' => 'required|numeric|min:0',
            'est_gratuit' => 'boolean',
        ]);

        $validated['est_gratuit'] = $request->boolean('est_gratuit');
        $validated['edition_id'] = $edition->id;

        if ($validated['est_gratuit']) {
            $validated['prix'] = 0;
        }

        Category::create($validated);

        return back()->with('success', 'Catégorie ajoutée.');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prix' => 'required|numeric|min:0',
            'est_gratuit' => 'boolean',
        ]);

        $validated['est_gratuit'] = $request->boolean('est_gratuit');

        if ($validated['est_gratuit']) {
            $validated['prix'] = 0;
        }

        $category->update($validated);

        return back()->with('success', 'Catégorie modifiée.');
    }

    public function destroyCategory(Category $category)
    {
        if ($category->registrants()->exists()) {
            return back()->with('error', 'Impossible de supprimer une catégorie avec des inscrits.');
        }

        $category->delete();

        return back()->with('success', 'Catégorie supprimée.');
    }
}
