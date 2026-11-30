<?php

namespace App\Http\Requests\Admin\Market;

use App\Modules\MarketManagement\Validators\SpotsCapacityValidator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Validator;

class MarketRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'image' => ['nullable', 'file', 'mimes:jpeg,jpg,png,webp', 'max:3072'],
            'description' => 'nullable|string|max:2000',
            'description_en' => 'nullable|string|max:2000|required_with:description',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'market_category_id' => 'nullable|integer',
            'registration_deadline' => 'nullable|date|before:start_date',
            'confirmation_deadline' => 'nullable|date|before:start_date|after:registration_deadline',
            'location_id' => 'nullable|integer',
            'location_price' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:2000',
            'spots' => 'nullable|array',
            'spots.*.id' => ['sometimes', 'integer', 'exists:spots,id'],
            'spots.*.name' => 'required|string|max:255',
            'spots.*.price' => 'nullable|numeric|min:0',
            'spots.*.capacity' => 'nullable|integer|min:0',
            'spots.*.description' => 'nullable|string|max:2000',
            'spots.*.description_en' => 'nullable|string|max:2000|required_with:spots.*.description',
            'spots_information' => 'nullable|string|max:2000',
            'spots_information_en' => 'nullable|string|max:2000|required_with:spots_information',
            'workshops_information' => 'nullable|string|max:2000',
            'workshops_information_en' => 'nullable|string|max:2000|required_with:workshops_information',
            'performers_information' => 'nullable|string|max:2000',
            'performers_information_en' => 'nullable|string|max:2000|required_with:performers_information',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom est obligatoire',
            'name.string' => 'Le nom doit être une chaine de caractères',
            'name.max' => 'Le nom ne doit pas dépasser 255 caractères',
            'image.file' => "L'image doit être un fichier",
            'image.mimes' => "L'image doit être de type jpeg, jpg, webp ou png",
            'image.max' => "L'image ne doit pas dépasser 3 Mo",
            'description.string' => 'La description doit être une chaine de caractères',
            'description.max' => 'La description ne doit pas dépasser 2000 caractères',
            'description_en.string' => 'La description en anglais doit être une chaine de caractères',
            'description_en.max' => 'La description en anglais ne doit pas dépasser 2000 caractères',
            'description_en.required_with' => 'La description en anglais est obligatoire lorsque la description est renseignée',
            'start_date.date' => 'La date de début doit être une date',
            'end_date.date' => 'La date de fin doit être une date',
            'end_date.after_or_equal' => 'La date de fin doit être postérieure ou égale à la date de début',
            'market_category_id.integer' => "L'id de la catégorie doit être un entier",
            'registration_deadline.date' => "La date limite d'inscription doit être une date",
            'registration_deadline.before' => "La date limite d'inscription doit antérieure à la date de début",
            'confirmation_deadline.date' => "La date limite d'inscription doit être une date",
            'confirmation_deadline.before' => 'La date limite de confirmation doit être antérieure à la date de début',
            'confirmation_deadline.after' => "La date limite de confirmation doit être postérieure à la date de de fin d'enregistrement",
            'location_id.integer' => "L'emplacement doit être un entier",
            'location_price.numeric' => "Le prix de l'emplacement doit être un nombre",
            'location_price.min' => "Le prix de l'emplacement doit être supérieur ou égal à 0",
            'notes.string' => 'Les notes doivent être une chaine de caractères',
            'notes.max' => 'Les notes ne doivent pas dépasser 2000 caractères',
            'spots.array' => 'Les emplacements doivent être un tableau',
            'spots.*.name.required' => "Le nom de l'emplacement est obligatoire",
            'spots.*.name.string' => "Le nom de l'emplacement doit être une chaine de caractères",
            'spots.*.name.max' => "Le nom de l'emplacement ne doit pas dépasser 255 caractères",
            'spots.*.price.numeric' => "Le prix de l'emplacement doit être un nombre",
            'spots.*.price.min' => "Le prix de l'emplacement doit être supérieur ou égal à 0",
            'spots.*.capacity.integer' => "La capacité de l'emplacement doit être un entier",
            'spots.*.capacity.min' => "La capacité de l'emplacement doit être supérieure ou égale à 0",
            'spots.*.description.string' => "La description de l'emplacement doit être une chaine de caractères",
            'spots.*.description.max' => "La description de l'emplacement ne doit pas dépasser 2000 caractères",
            'spots.*.description_en.string' => "La description de l'emplacement en anglais doit être une chaine de caractères",
            'spots.*.description_en.max' => "La description de l'emplacement en anglais ne doit pas dépasser 2000 caractères",
            'spots.*.description_en.required_with' => 'La description en anglais est obligatoire lorsque la description est renseignée',
            'spots_information.string' => "L'information doit être une chaine de caractères",
            'spots_information.max' => "L'information ne doit pas dépasser 2000 caractères",
            'spots_information_en.string' => "L'information en anglais doit être une chaine de caractères",
            'spots_information_en.max' => "L'information en anglais ne doit pas dépasser 2000 caractères",
            'spots_information_en.required_with' => "L'information en anglais est obligatoire lorsque l'information est renseignée",
            'workshops_information.string' => "L'information sur les ateliers doit être une chaine de caractères",
            'workshops_information.max' => "L'information sur les ateliers ne doit pas dépasser 2000 caractères",
            'workshops_information_en.string' => "L'information sur les ateliers en anglais doit être une chaine de caractères",
            'workshops_information_en.max' => "L'information sur les ateliers en anglais ne doit pas dépasser 2000 caractères",
            'workshops_information_en.required_with' => "L'information sur les ateliers en anglais est obligatoire lorsque l'information est renseignée",
            'performers_information.string' => "L'information sur les artistes doit être une chaine de caractères",
            'performers_information.max' => "L'information sur les artistes ne doit pas dépasser 2000 caractères",
            'performers_information_en.string' => "L'information sur les artistes en anglais doit être une chaine de caractères",
            'performers_information_en.max' => "L'information sur les artistes en anglais ne doit pas dépasser 2000 caractères",
            'performers_information_en.required_with' => "L'information sur les artistes en anglais est obligatoire lorsque l'information est renseignée",
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $spotsValidator = new SpotsCapacityValidator;

                try {
                    $spotsValidator->validate($this->input('spots', []));
                } catch (ValidationException $e) {
                    foreach ($e->errors() as $field => $messages) {
                        foreach ($messages as $message) {
                            $validator->errors()->add($field, $message);
                        }
                    }
                }
            },
        ];
    }
}
