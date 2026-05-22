<?php

namespace App\Http\Controllers;

use App\Models\Citoyen;
use App\Http\Requests\StoreCitoyenRequest;
use Illuminate\Support\Facades\Auth;

class CitoyenController extends Controller
{
    // Afficher la liste de tous les citoyens (Vue Admin/Agent)
    public function index()
    {
        $citoyens = Citoyen::with('user')->latest()->get();
        return view('citoyens.index', compact('citoyens'));
    }

    // Afficher le formulaire d'enrôlement du profil
    public function create()
    {
        if (Auth::user()->citoyen) {
            return redirect()->route('dashboard')->with('info', 'Votre profil est déjà configuré.');
        }

        return view('citoyens.create');
    }

    // Enregistrer le profil citoyen en base de données
    public function store(StoreCitoyenRequest $request)
    {
        if (Auth::user()->citoyen) {
            return redirect()->route('dashboard');
        }

        Auth::user()->citoyen()->create($request->validated());

        return redirect()->route('dashboard')->with('success', 'Enrôlement réussi avec succès !');
    }
}
