<?php

namespace App\Modules\MarketManagement\Services;

use App\Models\Market;
use App\Models\Spot;
use App\Modules\MarketManagement\DTO\MarketDto;
use App\Modules\MarketManagement\DTO\SpotDto;
use App\Modules\Shared\Enums\ApplicationType;
use App\Modules\Shared\Services\FileService;

class MarketService
{
    public function __construct(
        protected FileService $fileService,
    )
    {
    }

    public function createMarket(MarketDto $marketDto): Market
    {
        $data = $marketDto->toArray();

        if ($marketDto->image) {
            $data['image'] = $this->fileService->saveFile($marketDto->image, 'images/markets');
        }

        return Market::create($data);
    }

    public function createSpots(Market $market, array $spotDtos): void
    {
        foreach ($spotDtos as $spotDto) {
            $market->spots()->create($spotDto->toArray());
        }
    }

    public function deleteMarket(Market $market): void
    {
        $image = $market->image;

        $market->delete();

        $this->fileService->deleteFile($image);
    }

    public function deleteMarketImage(Market $market): void
    {
        $this->fileService->deleteFile($market->image);
    }

    public function updateMarket(Market $market, MarketDto $marketDto): void
    {
        $data = $marketDto->toArray();

        if (isset($data['image'])) {
            $data = $this->storeNewImageAndGetPath($market, $data);
        } else {
            $data = $this->getExistingImagePath($data, $market);
        }

        $market->update($data);
    }

    private function storeNewImageAndGetPath(Market $market, array $marketData): array
    {
        $marketData['image'] = new FileService()->updateFile(
            $marketData['image'],
            $market->image,
            'images/markets'
        );

        return $marketData;
    }

    private function getExistingImagePath(array $marketData, Market $market): array
    {
        $marketData['image'] = $market['image'];

        return $marketData;
    }

    public function updateSpots(Market $market, array $spotDtos): void
    {
        $this->deleteRemovedSpots($market, $spotDtos);

        foreach ($spotDtos as $spotDto) {
            if (isset($spotDto->id)) {
                $this->updateSpot($spotDto);
            } else {
                $this->createSpot($market, $spotDto);
            }
        }
    }

    private function deleteRemovedSpots(Market $market, array $spotDtos): void
    {
        $incomingIds = collect($spotDtos)
            ->pluck('id')
            ->filter()  // filtre les nouveaux spots ayant un id null
            ->all();

        $query = $market->spots();

        if (!empty($incomingIds)) {
            $query->whereNotIn('id', $incomingIds);
        }

        $query->delete(); // Massive delete
    }

    private function updateSpot(SpotDto $spotDto): void
    {
        Spot::find($spotDto->id)?->update($spotDto->toArray());
    }

    private function createSpot(Market $market, SpotDto $spotDto): void
    {
        $market->spots()->create($spotDto->toArray());
    }

    public function createContractTemplate(Market $market): void
    {
        $template = $market->contractTemplates()->create([
            'type' => ApplicationType::Spot,
        ]);

        $sections = __('contract_templates.spot.sections');

        foreach ($sections as $index => $section) {
            $template->sections()->create([
                'position' => $index + 1,
                'title' => $section['title'],
                'content' => $section['content'],
            ]);
        }
    }
}
