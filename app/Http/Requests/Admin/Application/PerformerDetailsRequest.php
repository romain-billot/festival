<?php

namespace App\Http\Requests\Admin\Application;

use Illuminate\Foundation\Http\FormRequest;

class PerformerDetailsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'duration' => ['nullable', 'integer', 'min:1', 'max:1440'],
            'flexible_duration' => ['nullable', 'boolean'],
            'cost' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'requirements' => ['nullable', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'duration.integer' => 'La durée doit être un nombre entier',
            'duration.min' => 'La durée doit être d\'au moins 1 minute',
            'duration.max' => 'La durée ne peut pas dépasser 1440 minutes (24 heures)',
            'cost.numeric' => 'Le coût doit être un nombre',
            'cost.min' => 'Le coût doit être positif',
            'cost.max' => 'Le coût ne peut pas dépasser 999999.99',
            'requirements.string' => 'Les besoins spécifiques doivent être du texte',
            'requirements.max' => 'Les besoins spécifiques ne doivent pas dépasser 2000 caractères',
            'notes.string' => 'Les notes doivent être du texte',
            'notes.max' => 'Les notes ne doivent pas dépasser 2000 caractères',
        ];
    }
}