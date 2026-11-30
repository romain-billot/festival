<?php

namespace App\Http\Requests\Public\Application;

use App\Models\Exhibitor;
use App\Modules\Shared\Services\AddressOptions;
use App\Modules\Shared\Traits\NormalizesEmail;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Propaganistas\LaravelPhone\Rules\Phone;

class ApplicationRequest extends FormRequest
{
    use NormalizesEmail;

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            // Exhibitor Details
            'email' => ['required', 'email', 'max:255'],
            'firstname' => ['required', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'pronoun' => ['required', 'string', Rule::in(['il', 'elle', 'iel'])],
            'phone' => ['required', 'max:20', (new Phone)->international()->country('CA')->country('US')],
            'street_address' => ['required', 'string', 'max:255'],
            'postal_code' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', Rule::in($this->supportedCountries())],
            'state' => $this->stateRules(),
            'company' => ['required', 'string', 'max:255'],
            'social_media' => ['required', 'string', 'max:2000'],
            'categories' => ['required', 'array', 'min:1'],
            'categories.*' => ['required', 'integer', 'exists:exhibitor_categories,id'],
            'other_category' => ['nullable', 'string', 'max:2000'],
            'description' => ['required', 'string', 'max:2000'],
            'images' => ['required', 'array', 'min:3', 'max:5'],
            'data_retention_consent' => ['required', 'boolean'],

            // Application Details
            'market_id' => ['required', 'integer', 'exists:markets,id'],
            'apply_for_spot' => ['nullable', 'boolean'],
            'apply_for_workshop' => ['nullable', 'boolean'],
            'apply_for_performer' => ['nullable', 'boolean'],
            'website' => ['prohibited'], // Honeypot - doit rester vide
        ];

        // Spot Application Rules (required only if apply_for_spot is true)
        if ($this->boolean('apply_for_spot')) {
            $rules = array_merge($rules, [
                'spot_id' => ['required', 'integer', 'exists:spots,id'],
                'spot_sharing' => ['required', 'boolean'],
                'spot_information_sharing' => ['nullable', 'string', 'max:2000'],
                'spot_need_larger_space' => ['nullable', 'boolean'],
                'spot_need_larger_space_details' => ['nullable', 'string', 'max:5000'],
                'spot_location_preference' => ['nullable', 'string', 'max:2000'],
                'spot_requirements' => ['nullable', 'string', 'max:5000'],
            ]);
        }

        // Workshop Application Rules (required only if apply_for_workshop is true)
        if ($this->boolean('apply_for_workshop')) {
            $rules = array_merge($rules, [
                'workshop_candidate_description' => ['required', 'string', 'max:5000'],
                'workshop_duration' => ['required', 'integer', Rule::in([30, 45, 60, 90])],
                'workshop_flexible_duration' => ['nullable', 'boolean'],
                'workshop_max_capacity' => ['nullable', 'integer', 'min:1', 'max:100'],
                'workshop_cost' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
                'workshop_participant_cost' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
                'workshop_requirements' => ['nullable', 'string', 'max:5000'],
            ]);
        }

        // Performer Application Rules (required only if apply_for_performer is true)
        if ($this->boolean('apply_for_performer')) {
            $rules = array_merge($rules, [
                'performer_candidate_description' => ['required', 'string', 'max:5000'],
                'performer_duration' => ['nullable', 'integer', 'min:3', 'max:10'], // 3 min à 10 min
                'performer_flexible_duration' => ['nullable', 'boolean'],
                'performer_cost' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
                'performer_requirements' => ['nullable', 'string', 'max:5000'],
            ]);
        }

        return $rules;
    }

    private function supportedCountries(): array
    {
        return AddressOptions::countryCodes();
    }

    private function stateRules(): array
    {
        return match ($this->input('country')) {
            'CA' => ['required', 'string', Rule::in(AddressOptions::provinceCodes())],
            'US' => ['required', 'string', Rule::in(AddressOptions::stateCodes())],
            default => ['required', 'string', 'max:10'],
        };
    }

    public function messages(): array
    {
        return [
            'email.required' => __('validation.email.required'),
            'email.email' => __('validation.email.email'),
            'email.max' => __('validation.email.max'),

            'firstname.required' => __('validation.firstname.required'),
            'firstname.string' => __('validation.firstname.string'),
            'firstname.max' => __('validation.firstname.max'),

            'lastname.required' => __('validation.lastname.required'),
            'lastname.string' => __('validation.lastname.string'),
            'lastname.max' => __('validation.lastname.max'),

            'pronoun.required' => __('validation.pronoun.required'),
            'pronoun.in' => __('validation.pronoun.in'),

            'phone.required' => __('validation.phone_required'),
            'phone.max' => __('validation.phone'),

            'street_address.required' => __('validation.street_address.required'),
            'street_address.string' => __('validation.street_address.string'),
            'street_address.max' => __('validation.street_address.max'),
            'postal_code.required' => __('validation.postal_code.required'),
            'postal_code.string' => __('validation.postal_code.string'),
            'postal_code.max' => __('validation.postal_code.max'),
            'city.required' => __('validation.city.required'),
            'city.string' => __('validation.city.string'),
            'city.max' => __('validation.city.max'),
            'state.required' => __('validation.state.required'),
            'state.string' => __('validation.state.string'),
            'state.max' => __('validation.state.max'),
            'country.required' => __('validation.country.required'),
            'country.string' => __('validation.country.string'),
            'country.max' => __('validation.country.max'),

            'company.required' => __('validation.company.required'),
            'company.string' => __('validation.company.string'),
            'company.max' => __('validation.company.max'),

            'social_media.required' => __('validation.social_media.required'),
            'social_media.string' => __('validation.social_media.string'),
            'social_media.max' => __('validation.social_media.max'),

            'categories.required' => __('validation.categories.required'),
            'categories.min' => __('validation.categories.min'),

            'description.required' => __('validation.description.required'),
            'description.string' => __('validation.description.string'),
            'description.max' => __('validation.description.max'),

            'images.required' => __('validation.images.required'),
            'images.min' => __('validation.images.min'),
            'images.max' => __('validation.images.max'),
            'images.*.image' => __('validation.images.image'),
            'images.*.max' => __('validation.images.max'),

            'data_retention_consent.required' => __('validation.data_retention_consent.required'),
            'data_retention_consent.boolean' => __('validation.data_retention_consent.boolean'),

            'market_id.required' => __('validation.market_id.required'),
            'market_id.integer' => __('validation.market_id.integer'),

            'spot_id.required' => __('validation.spot_id.required'),
            'spot_id.integer' => __('validation.spot_id.integer'),

            'spot_sharing.required' => __('validation.spot_sharing.required'),
            'spot_sharing.boolean' => __('validation.spot_sharing.boolean'),

            'spot_information_sharing.string' => __('validation.spot_information_sharing.string'),
            'spot_information_sharing.max' => __('validation.spot_information_sharing.max'),

            'spot_location_preference.string' => __('validation.spot_location_preference.string'),
            'spot_location_preference.max' => __('validation.spot_location_preference.max'),

            'spot_requirements.string' => __('validation.spot_requirements.string'),
            'spot_requirements.max' => __('validation.spot_requirements.max'),

            'workshop_candidate_description.required' => __('validation.workshop_candidate_description.required'),
            'workshop_candidate_description.string' => __('validation.workshop_candidate_description.string'),
            'workshop_candidate_description.max' => __('validation.workshop_candidate_description.max'),

            'workshop_duration.required' => __('validation.workshop_duration.required'),
            'workshop_duration.integer' => __('validation.workshop_duration.integer'),
            'workshop_duration.min' => __('validation.workshop_duration.min'),
            'workshop_duration.max' => __('validation.workshop_duration.max'),

            'workshop_max_capacity.integer' => __('validation.workshop_max_capacity.integer'),
            'workshop_max_capacity.min' => __('validation.workshop_max_capacity.min'),
            'workshop_max_capacity.max' => __('validation.workshop_max_capacity.max'),

            'workshop_cost.numeric' => __('validation.workshop_cost.numeric'),
            'workshop_cost.min' => __('validation.workshop_cost.min'),
            'workshop_cost.max' => __('validation.workshop_cost.max'),

            'workshop_participant_cost.numeric' => __('validation.workshop_participant_cost.numeric'),
            'workshop_participant_cost.min' => __('validation.workshop_participant_cost.min'),
            'workshop_participant_cost.max' => __('validation.workshop_participant_cost.max'),

            'workshop_requirements.string' => __('validation.workshop_requirements.string'),
            'workshop_requirements.max' => __('validation.workshop_requirements.max'),

            'performer_candidate_description.required' => __('validation.performer_candidate_description.required'),
            'performer_candidate_description.string' => __('validation.performer_candidate_description.string'),
            'performer_candidate_description.max' => __('validation.performer_candidate_description.max'),

            'performer_duration.integer' => __('validation.performer_duration.integer'),
            'performer_duration.min' => __('validation.performer_duration.min'),
            'performer_duration.max' => __('validation.performer_duration.max'),

            'performer_cost.numeric' => __('validation.performer_cost.numeric'),
            'performer_cost.min' => __('validation.performer_cost.min'),
            'performer_cost.max' => __('validation.performer_cost.max'),

            'performer_requirements.string' => __('validation.performer_requirements.string'),
            'performer_requirements.max' => __('validation.performer_requirements.max'),
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $this->validateImages($validator);
                $this->validateApplicationTypes($validator);
                $this->createGlobalErrorMessage($validator);
            },
        ];
    }

    protected function validateImages(Validator $validator): void
    {
        $images = $this->all()['images'] ?? [];

        $exhibitor = Exhibitor::find($this->input('exhibitor_id'));
        $existingImages = $exhibitor ? $exhibitor->images->pluck('image')->toArray() : [];

        foreach ($images as $index => $image) {
            if ($image instanceof UploadedFile) {
                $validator->addRules([
                    "images.{$index}" => ['image', 'max:10240'], // 10MB en kilo-octets
                ]);
            } else {
                // On teste que l'image existe dans les images de l'exposant
                $validator->addRules([
                    "images.{$index}" => [Rule::in($existingImages)],
                ]);
            }
        }
    }

    protected function validateApplicationTypes(Validator $validator): void
    {
        $applyForSpot = $this->boolean('apply_for_spot');
        $applyForWorkshop = $this->boolean('apply_for_workshop');
        $applyForPerformer = $this->boolean('apply_for_performer');

        if (! $applyForSpot && ! $applyForWorkshop && ! $applyForPerformer) {
            $validator->errors()->add('application_types', __('validation.at_least_one_application_type_required'));
        }
    }

    protected function createGlobalErrorMessage(Validator $validator): void
    {
        if (! $validator->errors()->isEmpty()) {
            $validator->errors()->add('message', __('messages.error.form_invalid'));
        }
    }
}
