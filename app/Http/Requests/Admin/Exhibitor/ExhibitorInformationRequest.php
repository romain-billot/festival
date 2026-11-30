<?php

namespace App\Http\Requests\Admin\Exhibitor;

use App\Models\Exhibitor;
use App\Modules\Shared\Services\AddressOptions;
use App\Modules\Shared\Traits\NormalizesEmail;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Propaganistas\LaravelPhone\Rules\Phone;

class ExhibitorInformationRequest extends FormRequest
{
    use NormalizesEmail;

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'firstname' => ['required', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'pronoun' => ['required', 'string', Rule::in(['il', 'elle', 'iel'])],
            'email' => [
                'required',
                'email',
                'max:255',
                $this->uniqueEmailRule(),
            ],
            'phone' => ['required', 'max:20', (new Phone)->international()->country('CA')->country('US')],
            'company' => ['required', 'string', 'max:255'],
            'social_media' => ['required', 'string', 'max:2000'],
            'description' => ['required', 'string', 'max:2000'],
            'categories' => ['required', 'array', 'min:1'],
            'categories.*' => ['required', 'integer', 'distinct', 'exists:exhibitor_categories,id'],
            'other_category' => ['nullable', 'string', 'max:2000'],
            'street_address' => ['required', 'string', 'max:255'],
            'postal_code' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', Rule::in(AddressOptions::countryCodes())],
            'state' => $this->stateRules(),
            'images' => ['required', 'array', 'min:3', 'max:5'],
        ];
    }

    /**
     * Case-insensitive uniqueness: PostgreSQL compares strings case-sensitively.
     */
    private function uniqueEmailRule(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            /** @var Exhibitor $exhibitor */
            $exhibitor = $this->route('exhibitor');

            $isTaken = Exhibitor::query()
                ->whereKeyNot($exhibitor->getKey())
                ->withEmail((string) $value)
                ->exists();

            if ($isTaken) {
                $fail('Ce courriel est déjà utilisé par un autre exposant.');
            }
        };
    }

    /**
     * @return array<int, mixed>
     */
    private function stateRules(): array
    {
        return match ($this->input('country')) {
            'CA' => ['required', 'string', Rule::in(AddressOptions::provinceCodes())],
            'US' => ['required', 'string', Rule::in(AddressOptions::stateCodes())],
            default => ['required', 'string', 'max:10'],
        };
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            fn (Validator $validator) => $this->validateImages($validator),
        ];
    }

    /**
     * Each image is either a new upload or the path of one of the exhibitor's existing images.
     */
    protected function validateImages(Validator $validator): void
    {
        $images = $this->all()['images'] ?? [];

        if (! is_array($images)) {
            return;
        }

        /** @var Exhibitor $exhibitor */
        $exhibitor = $this->route('exhibitor');
        $existingImages = $exhibitor->images()->pluck('image')->all();
        $keptImages = [];

        foreach ($images as $index => $image) {
            if (is_string($image) && in_array($image, $keptImages, true)) {
                $validator->errors()->add("images.{$index}", 'Une même image ne peut pas être ajoutée plusieurs fois.');

                continue;
            }

            if (is_string($image)) {
                $keptImages[] = $image;
            }

            $rules = $image instanceof UploadedFile
                ? ['image', 'max:10240']
                : ['string', Rule::in($existingImages)];

            $imageValidator = validator(['image' => $image], ['image' => $rules]);

            if ($imageValidator->fails()) {
                $validator->errors()->add(
                    "images.{$index}",
                    $image instanceof UploadedFile
                        ? "L'image doit être une image valide de 10 Mo maximum."
                        : "L'image n'appartient pas à cet exposant."
                );
            }
        }
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'firstname.required' => 'Le prénom est requis.',
            'firstname.max' => 'Le prénom ne doit pas dépasser 255 caractères.',
            'lastname.required' => 'Le nom est requis.',
            'lastname.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'pronoun.required' => 'Le pronom est requis.',
            'pronoun.in' => 'Le pronom doit être il, elle ou iel.',
            'email.required' => 'Le courriel est requis.',
            'email.email' => 'Le courriel doit être une adresse valide.',
            'email.max' => 'Le courriel ne doit pas dépasser 255 caractères.',
            'email.unique' => 'Ce courriel est déjà utilisé par un autre exposant.',
            'phone.required' => 'Le téléphone est requis.',
            'phone.max' => 'Le numéro de téléphone est invalide.',
            'phone.phone' => 'Le numéro de téléphone est invalide.',
            'company.required' => "Le nom d'artiste ou de compagnie est requis.",
            'company.max' => "Le nom d'artiste ou de compagnie ne doit pas dépasser 255 caractères.",
            'social_media.required' => 'Les réseaux sociaux sont requis.',
            'social_media.max' => 'Les réseaux sociaux ne doivent pas dépasser 2000 caractères.',
            'description.required' => 'La description est requise.',
            'description.max' => 'La description ne doit pas dépasser 2000 caractères.',
            'categories.required' => 'Au moins une catégorie est requise.',
            'categories.min' => 'Au moins une catégorie est requise.',
            'categories.*.exists' => "La catégorie sélectionnée n'existe pas.",
            'other_category.max' => 'La catégorie autre ne doit pas dépasser 2000 caractères.',
            'street_address.required' => "L'adresse est requise.",
            'street_address.max' => "L'adresse ne doit pas dépasser 255 caractères.",
            'postal_code.required' => 'Le code postal est requis.',
            'postal_code.max' => 'Le code postal ne doit pas dépasser 255 caractères.',
            'city.required' => 'La ville est requise.',
            'city.max' => 'La ville ne doit pas dépasser 255 caractères.',
            'country.required' => 'Le pays est requis.',
            'country.in' => "Le pays sélectionné n'est pas pris en charge.",
            'state.required' => 'La province ou l\'état est requis.',
            'state.in' => 'La province ou l\'état sélectionné est invalide.',
            'state.max' => 'La province ou l\'état ne doit pas dépasser 10 caractères.',
            'images.required' => 'Au moins 3 images sont requises.',
            'images.min' => 'Au moins 3 images sont requises.',
            'images.max' => 'Un maximum de 5 images est autorisé.',
        ];
    }
}
