<?php

namespace App\Modules\ContractManagement\DTO;

final readonly class ContractTemplateSectionDto
{
    public function __construct(
        public int    $position,
        public string $title,
        public string $content,
    )
    {
    }
}
