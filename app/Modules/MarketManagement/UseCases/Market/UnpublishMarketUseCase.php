<?php

namespace App\Modules\MarketManagement\UseCases\Market;

use App\Models\Market;
use App\Modules\MarketManagement\Validators\PublishMarketValidator;
use Illuminate\Validation\ValidationException;

readonly class UnpublishMarketUseCase
{
    public function __construct(
        protected PublishMarketValidator $publishMarketValidator
    )
    {
    }

    public function __invoke(Market $market): void
    {
        $this->validateIsPublished($market);

        $market->unpublish();
    }

    private function validateIsPublished(Market $market): void
    {
        if (!$market->isPublished()) {
            throw ValidationException::withMessages([
                'message' => "Le marché n'est pas publié.",
            ]);
        }
    }
}
