<?php

namespace App\Modules\Shared\Traits;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

/**
 * Lowercases and trims the `email` input before validation.
 *
 * @mixin FormRequest
 */
trait NormalizesEmail
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => Str::lower(trim($this->input('email')))]);
        }
    }
}
