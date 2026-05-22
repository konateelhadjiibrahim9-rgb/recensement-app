<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCitoyenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Autoriser la requête
    }

    public function rules(): array
    {
        return [
            'nom'        => 'required|string|max:255',
            'prenom'     => 'required|string|max:255',
            'telephone'  => 'required|string|max:20',
            'localite'   => 'required|string|max:255',
            'profession' => 'nullable|string|max:255',
        ];
    }
}