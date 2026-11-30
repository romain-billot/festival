<?php

namespace App\Http\Requests\Admin\Market;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Validator;

class LocationRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'description_en' => ['nullable', 'string', 'max:2000', 'required_with:description'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'planImages' => ['nullable', 'array'],
            'planImages.*.name' => ['required', 'string', 'max:255'],
            'planImages.*.image' => ['required'],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Le nom est obligatoire',
            'name.string' => 'Le nom doit être une chaine de caractères',
            'name.max' => 'Le nom ne doit pas dépasser 255 caractères',
            'address.required' => 'L\'adresse est obligatoire',
            'address.string' => 'L\'adresse doit être une chaine de caractères',
            'address.max' => 'L\'adresse ne doit pas dépasser 255 caractères',
            'description.string' => 'La description doit être une chaine de caractères',
            'description.max' => 'La description ne doit pas dépasser 2000 caractères',
            'description_en.string' => 'La description en anglais doit être une chaine de caractères',
            'description_en.max' => 'La description en anglais ne doit pas dépasser 2000 caractères',
            'description_en.required_with' => 'La description en anglais est obligatoire lorsque la description est renseignée',
            'notes.string' => 'Les notes doivent être une chaine de caractères',
            'notes.max' => 'Les notes ne doivent pas dépasser 2000 caractères',
            'planImages.array' => 'Les images du plan doivent être un tableau',
            'planImages.*.file.required' => 'Le fichier de l\'image du plan est obligatoire',
            'planImages.*.file.file' => 'Le fichier de l\'image du plan doit être un fichier',
            'planImages.*.file.mimes' => 'Le fichier de l\'image du plan doit être de type jpeg, jpg, webp ou png',
            'planImages.*.file.max' => 'Le fichier de l\'image du plan ne doit pas dépasser 3 Mo',
            'planImages.*.name.required' => 'Le nom de l\'image du plan est obligatoire',
            'planImages.*.name.string' => 'Le nom de l\'image du plan doit être une chaine de caractères',
            'planImages.*.name.max' => 'Le nom de l\'image du plan ne doit pas dépasser 255 caractères',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $this->validateImages($validator);
            },
        ];
    }

    protected function validateImages(Validator $validator): void
    {
        $planImages = $this->all()['planImages'] ?? [];

        foreach ($planImages as $index => $planImage) {
            if ($planImage instanceof UploadedFile) {
                $validator->addRules([
                    "planImages.{$index}.image" => ['file', 'max:3072'], // 3MB en kilo-octets
                ]);
            } else {
                $validator->addRules([
                    "planImages.{$index}.image" => ['string', 'max:255'],
                ]);
            }
        }
    }
}
