<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFormulairebarRequest;
use App\Http\Requests\UpdateFormulairebarRequest;
use App\Models\Barometre;
use App\Models\Compagnie;
use App\Models\Formulairebar;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FormulairebarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $trimestres = Barometre::select('compagnie_id', 'trimestre', DB::raw('COUNT(*) as total'))
            ->groupBy('compagnie_id', 'trimestre')
            ->get();

        return view('formulairebarometre.trimestre', compact('trimestres'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('formulairebarometre.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFormulairebarRequest $request)
    {
        $compagnies = Compagnie::all();

        foreach ($compagnies as $compagnie) {
            for ($trimestre = 1; $trimestre <= 4; $trimestre++) {
                $exist = Formulairebar::where('compagnie_id', $compagnie->id)
                    ->where('trimestre', $trimestre)
                    ->exists();

                if (!$exist) {
                    Formulairebar::create([
                        'compagnie_id' => $compagnie->id,
                        'trimestre' => $trimestre,
                    ]);
                }
            }
        }

        return redirect()->route('formulairebarometre.trimesters')->with('success', 'Enregistrement effectue avec succes.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Formulairebar $formulairebar)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Formulairebar $formulairebar)
    {
        return redirect()->route('barometres.create', $formulairebar);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateFormulairebarRequest $request, Formulairebar $formulairebar)
    {
        $formulairebar->update($request->validated());

        return redirect()->route('formulairebarometre.trimesters')
            ->withSuccess('Le formulaire a ete mis a jour avec succes.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Formulairebar $formulairebar)
    {
        $formulairebar->delete();

        return redirect()->route('formulairebarometre.trimesters')
            ->withSuccess('Le formulaire a ete supprime avec succes.');
    }

    public function listTrimesters()
    {
        $trimesters = [
            '1er trimestre' => 'du 1er janvier au 31 mars',
            '2eme trimestre' => 'du 1er avril au 30 juin',
            '3eme trimestre' => 'du 1er juillet au 30 septembre',
            '4eme trimestre' => 'du 1er octobre au 31 decembre',
        ];

        $currentUserCompagnieId = Auth::user()->compagnie_id;

        $barometre = Barometre::select('compagnie_id', 'trimestre', DB::raw('COUNT(*) as total'))
            ->where('compagnie_id', $currentUserCompagnieId)
            ->groupBy('compagnie_id', 'trimestre')
            ->get();

        $disabledTrimesters = [];

        foreach ($barometre as $barm) {
            $key = is_numeric($barm->trimestre) ? $barm->trimestre . 'eme trimestre' : $barm->trimestre;

            if (array_key_exists($key, $trimesters)) {
                $disabledTrimesters[$key] = $barm->total > 0;
            }
        }

        $currentQuarter = now()->quarter;
        $quartersToDisplay = [
            ((($currentQuarter - 1) + 4) % 4) ?: 4,
            ((($currentQuarter - 2) + 4) % 4) ?: 4,
            ((($currentQuarter - 3) + 4) % 4) ?: 4,
        ];

        $compagnie = Auth::user()?->compagnie;
        $filteredFormulairebars = collect();

        if ($compagnie) {
            $filteredFormulairebars = $compagnie->formulairebars()
                ->whereIn('trimestre', $quartersToDisplay)
                ->orderBy('trimestre')
                ->with('notification')
                ->get();
        }

        return view('formulairebarometre.trimesters', compact(
            'trimesters',
            'disabledTrimesters',
            'filteredFormulairebars',
            'compagnie'
        ));
    }
}
