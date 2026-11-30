<?php

namespace App\Modules\ApplicationManagement\Services;

use Illuminate\Support\Facades\Cache;

class EmailValidationCodeStore
{
    public function store(string $email, string $code): void
    {
        Cache::put("email_validation_{$email}", [
            'code' => $code,
        ], now()->addMinutes(15));
    }

    public function retrieve(string $email): ?array
    {
        return Cache::get("email_validation_{$email}");
    }

    public function delete(string $email): void
    {
        Cache::forget("email_validation_{$email}");
    }
}
