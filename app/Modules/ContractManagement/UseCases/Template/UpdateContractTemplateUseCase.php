<?php

namespace App\Modules\ContractManagement\UseCases\Template;

use App\Models\ContractTemplate;
use Illuminate\Support\Facades\DB;

class UpdateContractTemplateUseCase
{
    public function __invoke(ContractTemplate $template, array $sections): ContractTemplate
    {
        return DB::transaction(function () use ($template, $sections) {
            // Delete existing sections
            $template->sections()->delete();

            // Create new sections
            foreach ($sections as $index => $section) {
                $template->sections()->create([
                    'position' => $index + 1,
                    'title' => $section['title'],
                    'content' => $section['content'],
                ]);
            }

            return $template->load('sections');
        });
    }
}