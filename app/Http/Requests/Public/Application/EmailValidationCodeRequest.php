<?php

namespace App\Http\Requests\Public\Application;

use App\Modules\Shared\Traits\NormalizesEmail;
use Illuminate\Foundation\Http\FormRequest;

class EmailValidationCodeRequest extends FormRequest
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
            'email' => ['required', 'email', 'max:255'],
            'code' => ['required'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => __('mails.public.email_validation.code.required'),
        ];
    }
}
