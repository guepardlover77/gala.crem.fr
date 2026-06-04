<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalaEdition;
use App\Models\GalaTable;
use App\Models\Registrant;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index()
    {
        $edition = GalaEdition::current();

        $tables = $edition->tables()
            ->with('registrants.category')
            ->withCount('registrants')
            ->orderBy('numero')
            ->get();

        return view('admin.tables.index', compact('tables', 'edition'));
    }

    public function removeRegistrant(Registrant $registrant)
    {
        $registrant->update(['table_id' => null]);

        return back()->with('success', $registrant->nomComplet() . ' retiré de sa table.');
    }

    public function moveRegistrant(Request $request, Registrant $registrant)
    {
        $validated = $request->validate([
            'table_id' => 'required|exists:gala_tables,id',
        ]);

        $table = GalaTable::findOrFail($validated['table_id']);

        if ($table->placesRestantes() <= 0) {
            return back()->with('error', 'Cette table est complète.');
        }

        $registrant->update(['table_id' => $table->id]);

        return back()->with('success', $registrant->nomComplet() . ' déplacé à la table ' . $table->numero . '.');
    }
}
