<?php

namespace App\Http\Requests\Public\Contract;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;
use function __;

class MarketContractRequest extends FormRequest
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
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if (!$validator->errors()->isEmpty()) {
                    $validator->errors()->add('message', __('messages.error.form_invalid'));
                }
            },
        ];
    }
}
