<?php

namespace App\Modules\Shared\UseCases;

use App\Models\Setting;

class UpdateCompanySettingsUseCase
{
    public function __invoke(array $settings): void
    {
        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }
    }
}