<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBesoinRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Autoriser la requête
    }

    public function rules(): array
    {
        return [
            'categorie'   => 'required|string|in:Eau,Électricité,Route,Santé,Éducation',
            'priorite'    => 'required|string|in:Faible,Moyenne,Haute',
            'description' => 'required|string|min:10',
        ];
    }
}