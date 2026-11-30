<?php

namespace App\Http\Requests\Admin\Contract;

use Illuminate\Foundation\Http\FormRequest;

class ContractTemplateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'sections' => 'required|array|min:1',
            'sections.*.title' => 'required|string|max:255',
            'sections.*.content' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'sections.required' => 'Les sections sont obligatoires',
            'sections.array' => 'Les sections doivent être un tableau',
            'sections.min' => 'Au moins une section est requise',
            'sections.*.title.required' => 'Le titre de la section est obligatoire',
            'sections.*.title.string' => 'Le titre de la section doit être une chaine de caractères',
            'sections.*.title.max' => 'Le titre de la section ne doit pas dépasser 255 caractères',
            'sections.*.content.required' => 'Le contenu de la section est obligatoire',
            'sections.*.content.string' => 'Le contenu de la section doit être une chaine de caractères',
        ];
    }
}
