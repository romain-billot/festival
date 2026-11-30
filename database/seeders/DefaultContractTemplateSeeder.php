<?php

namespace Database\Seeders;

use App\Models\ContractTemplate;
use App\Models\Market;
use App\Models\Setting;
use App\Modules\Shared\Enums\ApplicationType;
use Illuminate\Database\Seeder;

class DefaultContractTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $markets = Market::all();

        foreach ($markets as $market) {
            $this->createTemplateForMarket($market, ApplicationType::Spot);
        }
    }

    protected function createTemplateForMarket(Market $market, ApplicationType $type): void
    {
        $template = ContractTemplate::firstOrCreate(
            [
                'market_id' => $market->id,
                'type' => $type,
            ]
        );

        if ($template->sections()->count() === 0) {
            $this->createDefaultSections($template, $type);
        }
    }

    protected function createDefaultSections(ContractTemplate $template, ApplicationType $type): void
    {
        $sections = $this->getDefaultSections($type);

        foreach ($sections as $index => $section) {
            $template->sections()->create([
                'position' => $index + 1,
                'title' => $section['title'],
                'content' => $this->replaceVariables($section['content']),
            ]);
        }
    }

    protected function getDefaultSections(ApplicationType $type): array
    {
        $translations = trans('contract_templates.' . $type->value);

        return $translations['sections'] ?? [];
    }

    protected function replaceVariables(string $content): string
    {
        $companyName = Setting::get('company_name', 'Festival Jouissif Montréal');

        return str_replace('{company_name}', $companyName, $content);
    }
}
