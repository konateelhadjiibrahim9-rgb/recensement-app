<?php

namespace App\Http\Controllers;

use App\Models\Besoin;
use App\Http\Requests\StoreBesoinRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class BesoinController extends Controller
{
    // Afficher la liste des besoins
    public function index()
    {
        $user = Auth::user();

        if ($user->email === 'admin@grandsponts.ci') {
            $besoins = Besoin::with('citoyen')->latest()->get();
        } else {
            $besoins = $user->citoyen ? $user->citoyen->besoins()->latest()->get() : collect();
        }

        return view('besoins.index', compact('besoins'));
    }

    // Formulaire d'expression d'un besoin
    public function create()
    {
        if (!Auth::user()->citoyen) {
            return redirect()->route('citoyens.create')->with('warning', 'Vous devez d\'abord compléter votre enrôlement.');
        }

        return view('besoins.create');
    }

    // Enregistrer le besoin
    public function store(StoreBesoinRequest $request)
    {
        $citoyen = Auth::user()->citoyen;

        if (!$citoyen) {
            return redirect()->route('citoyens.create');
        }

        $citoyen->besoins()->create($request->validated());

        return redirect()->route('besoins.index')->with('success', 'Votre besoin a été enregistré et sera analysé.');
    }

    // Permettre à l'administration de modifier le statut
    public function update(Request $request, Besoin $besoin)
    {
        if (Auth::user()->email !== 'admin@grandsponts.ci') {
            abort(403, 'Action non autorisée.');
        }

        $request->validate([
            'statut' => 'required|string|in:En attente,En cours,Validé'
        ]);

        $besoin->update(['statut' => $request->statut]);

        return back()->with('success', 'Statut du besoin mis à jour.');
    }
}
