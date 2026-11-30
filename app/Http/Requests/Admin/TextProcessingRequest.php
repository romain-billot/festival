<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TextProcessingRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'text' => ['required', 'string', 'max:10000'],
            'correct' => ['sometimes', 'boolean'],
            'translate' => ['sometimes', 'boolean'],
            'target_language' => ['required_if:translate,true', 'string', Rule::in(['fr', 'en'])],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $correct = $this->input('correct', false);
            $translate = $this->input('translate', false);

            if (!$correct && !$translate) {
                $validator->errors()->add('correct', 'Au moins une action (correction ou traduction) doit être spécifiée.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'text.required' => 'Le texte est requis',
            'text.string' => 'Le texte doit être une chaîne de caractères',
            'text.max' => 'Le texte ne doit pas dépasser 10000 caractères',
            'correct.boolean' => 'La valeur de correction doit être un booléen',
            'translate.boolean' => 'La valeur de traduction doit être un booléen',
            'target_language.required_if' => 'La langue cible est requise pour la traduction',
            'target_language.string' => 'La langue cible doit être une chaîne de caractères',
            'target_language.in' => 'La langue cible doit être "fr" ou "en"',
        ];
    }
}
