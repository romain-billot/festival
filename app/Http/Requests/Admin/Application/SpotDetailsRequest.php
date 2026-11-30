<?php

namespace App\Http\Requests\Admin\Application;

use Illuminate\Foundation\Http\FormRequest;

class SpotDetailsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'spot_id' => ['required', 'integer', 'exists:spots,id'],
            'dates' => ['required', 'array', 'min:1'],
            'dates.*' => ['required', 'distinct', 'date_format:Y-m-d'],
            'stand_id' => ['nullable', 'string', 'max:255'],
            'spot_sharing' => ['required', 'boolean'],
            'information_sharing' => ['nullable', 'string', 'max:2000'],
            'need_larger_space' => ['required', 'boolean'],
            'need_larger_space_details' => ['nullable', 'string', 'max:5000'],
            'location_preference' => ['nullable', 'string', 'max:2000'],
            'requirements' => ['nullable', 'string', 'max:5000'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'dates.required' => 'Les dates de présence sont requises.',
            'dates.array' => 'Les dates de présence doivent être un tableau.',
            'dates.min' => 'Au moins une date de présence est requise.',
            'dates.*.required' => 'Chaque date de présence est requise.',
            'dates.*.date_format' => 'Chaque date de présence doit être au format YYYY-MM-DD.',
            'dates.*.distinct' => 'Les dates de présence doivent être uniques.',
            'stand_id.string' => "L'identifiant doit être une chaine de caractères",
            'stand_id.max' => "L'identifiant ne doit pas dépasser 255 caractères",
            'notes.string' => 'La note doit être une chaine de caractères',
            'notes.max' => 'La note ne doit pas dépasser 2000 caractères',
        ];
    }
}