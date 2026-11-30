<?php

namespace App\Modules\ContractManagement\DTO;

readonly class ContractSignatureDto
{
    public function __construct(
        public string $name,
        public string $ipAddress,
    )
    {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            ipAddress: $data['ip_address']
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'ip_address' => $this->ipAddress,
        ];
    }
}
