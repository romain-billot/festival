<?php

namespace App\Modules\MarketManagement\DTO;

readonly class MarketDetailsForAdminDto
{
    public function __construct(
        public int                              $id,
        public string                           $name,
        public ?string                          $image,
        public ?string                          $description,
        public ?string                          $descriptionEn,
        public ?string                          $notes,
        public ?string                          $startDate,
        public ?string                          $endDate,
        public ?string                          $registrationDeadline,
        public ?string                          $confirmationDeadline,
        public ?string                          $publishedAt,
        public ?float                           $locationPrice,
        public ?string                          $spotsInformation,
        public ?string                          $spotsInformationEn,
        public ?string                          $workshopsInformation,
        public ?string                          $workshopsInformationEn,
        public ?string                          $performersInformation,
        public ?string                          $performersInformationEn,
        public LocationDetailForAdminDto        $location,
        public MarketCategoryDetailsForAdminDto $marketCategory,
        /* @var SpotDetailsForAdminDto[] */
        public array                            $spots,
        /* @var SpotApplicationDetailsForAdminDto[] */
        public array                            $spotApplications,
        /* @var WorkshopApplicationDetailsForAdminDto[] */
        public array                            $workshopApplications,
        /* @var PerformerApplicationDetailsForAdminDto[] */
        public array                            $performerApplications,
        /* @var ContractTemplateDetailsForAdminDto[] */
        public array                            $contractTemplates,
    )
    {
    }
}
