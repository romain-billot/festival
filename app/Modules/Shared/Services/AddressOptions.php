<?php

namespace App\Modules\Shared\Services;

class AddressOptions
{
    public static function countryCodes(): array
    {
        return array_keys(trans('public/application.countries', [], 'fr'));
    }

    public static function provinceCodes(): array
    {
        return array_keys(trans('public/application.provinces', [], 'fr'));
    }

    public static function stateCodes(): array
    {
        return array_keys(trans('public/application.states', [], 'fr'));
    }

    public static function countries(): array
    {
        return self::toSelectOptions(
            trans('public/application.countries', [], 'fr'),
            trans('public/application.countries', [], 'en'),
        );
    }

    private static function toSelectOptions(array $fr, array $en): array
    {
        return array_map(fn(string $code) => [
            'code' => $code,
            'label_fr' => $fr[$code],
            'label_en' => $en[$code],
        ], array_keys($fr));
    }

    public static function provinces(): array
    {
        return self::toSelectOptions(
            trans('public/application.provinces', [], 'fr'),
            trans('public/application.provinces', [], 'en'),
        );
    }

    public static function states(): array
    {
        return self::toSelectOptions(
            trans('public/application.states', [], 'fr'),
            trans('public/application.states', [], 'en'),
        );
    }
}
