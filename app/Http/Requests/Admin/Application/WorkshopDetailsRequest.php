<?php

namespace App\Http\Requests\Admin\Application;

use App\Modules\ApplicationManagement\Enums\WorkshopPaymentType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WorkshopDetailsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'duration' => ['nullable', 'integer', Rule::in([30, 45, 60, 90])],
            'flexible_duration' => ['nullable', 'boolean'],
            'max_capacity' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'cost' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'participant_cost' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'requirements' => ['nullable', 'string', 'max:2000'],
            'payment_type' => ['nullable', Rule::enum(WorkshopPaymentType::class)],
            'animator_fee' => [
                Rule::requiredIf(fn() => $this->payment_type === WorkshopPaymentType::OrganiserPays->value),
                'nullable',
                'numeric',
                'min:0',
                'max:99999.99',
            ],
            'participant_price' => [
                Rule::requiredIf(fn() => $this->payment_type === WorkshopPaymentType::ParticipantPays->value),
                'nullable',
                'numeric',
                'min:0',
                'max:99999.99',
            ],
            'notes' => ['nullable', 'string', 'max:2000'],
            'sessions' => ['nullable', 'array'],
            'sessions.*.datetime' => ['required', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'duration.integer' => 'La durée doit être un nombre entier',
            'duration.min' => 'La durée doit être d\'au moins 1 minute',
            'duration.max' => 'La durée ne peut pas dépasser 1440 minutes (24 heures)',
            'max_capacity.integer' => 'La capacité maximale doit être un nombre entier',
            'max_capacity.min' => 'La capacité maximale doit être d\'au moins 1 personne',
            'max_capacity.max' => 'La capacité maximale ne peut pas dépasser 1000 personnes',
            'cost.numeric' => 'Le coût doit être un nombre',
            'cost.min' => 'Le coût doit être positif',
            'cost.max' => 'Le coût ne peut pas dépasser 999999.99',
            'participant_cost.numeric' => 'Le coût pour les participants doit être un nombre',
            'participant_cost.min' => 'Le coût pour les participants doit être positif',
            'participant_cost.max' => 'Le coût pour les participants ne peut pas dépasser 999999.99',
            'requirements.string' => 'Les besoins spécifiques doivent être du texte',
            'requirements.max' => 'Les besoins spécifiques ne doivent pas dépasser 2000 caractères',
            'payment_type.enum' => 'Le type de paiement sélectionné est invalide.',
            'animator_fee.required' => 'Le coût de l\'atelier est requis lorsque l\'organisateur paie.',
            'animator_fee.numeric' => 'Le coût de l\'atelier doit être un nombre.',
            'animator_fee.min' => 'Le coût de l\'atelier doit être supérieur ou égal à 0.',
            'animator_fee.max' => 'Le coût de l\'atelier ne peut pas dépasser 99999.99.',
            'participant_price.required' => 'Le prix par participant est requis lorsque le participant paie.',
            'participant_price.numeric' => 'Le prix par participant doit être un nombre.',
            'participant_price.min' => 'Le prix par participant doit être supérieur ou égal à 0.',
            'participant_price.max' => 'Le prix par participant ne peut pas dépasser 99999.99.',
            'notes.string' => 'Les notes doivent être du texte',
            'notes.max' => 'Les notes ne doivent pas dépasser 2000 caractères',
            'sessions.*.datetime.required' => 'La date et l\'heure de la session sont requises.',
            'sessions.*.datetime.date' => 'Le format de la date est incorrect.',
        ];
    }
}
