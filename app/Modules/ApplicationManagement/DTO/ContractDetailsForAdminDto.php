<?php

namespace App\Modules\ApplicationManagement\DTO;

readonly class ContractDetailsForAdminDto
{
    public function __construct(
        public string $id,
        public ?string $signedAt,
        public ?string $signatureExpiresAt,
        public ?string $link,
        public ?string $signingUrl,
    )
    {
    }
}
