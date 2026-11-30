<?php

namespace App\Modules\ContractManagement\DTO;

use App\Modules\Shared\Enums\ApplicationType;

final readonly class ContractTemplateDto
{
    public function __construct(
        public int             $marketId,
        public ApplicationType $type,
        public array           $sections = [],
    )
    {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            marketId: $data['market_id'],
            type: ApplicationType::from($data['type']),
            sections: $data['sections'] ?? [],
        );
    }
}