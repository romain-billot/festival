<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CompanySettingsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'company_name' => 'required|string|max:255',
            'company_email' => 'required|email|max:255',
            'company_phone' => 'required|string|max:20',
            'contract_signatory_name' => 'required|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'company_name.required' => 'Le nom de l\'entreprise est obligatoire',
            'company_name.string' => 'Le nom de l\'entreprise doit être une chaîne de caractères',
            'company_name.max' => 'Le nom de l\'entreprise ne doit pas dépasser 255 caractères',
            'company_email.required' => 'L\'adresse courriel de l\'entreprise est obligatoire',
            'company_email.email' => 'L\'adresse courriel doit être valide',
            'company_email.max' => 'L\'adresse courriel ne doit pas dépasser 255 caractères',
            'company_phone.required' => 'Le numéro de téléphone est obligatoire',
            'company_phone.string' => 'Le numéro de téléphone doit être une chaîne de caractères',
            'company_phone.max' => 'Le numéro de téléphone ne doit pas dépasser 20 caractères',
            'contract_signatory_name.required' => 'Le nom du signataire est obligatoire',
            'contract_signatory_name.string' => 'Le nom du signataire doit être une chaîne de caractères',
            'contract_signatory_name.max' => 'Le nom du signataire ne doit pas dépasser 255 caractères',
        ];
    }
}
