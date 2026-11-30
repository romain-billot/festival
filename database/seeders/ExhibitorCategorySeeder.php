<?php

namespace Database\Seeders;

use App\Models\ExhibitorCategory;
use Illuminate\Database\Seeder;

class ExhibitorCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ExhibitorCategory::create([
            'name' => 'Arts visuels',
            'name_en' => 'Visual Arts',
        ]);

        ExhibitorCategory::create([
            'name' => 'Artisanat',
            'name_en' => 'Crafts',
        ]);

        ExhibitorCategory::create([
            'name' => 'Communautaire',
            'name_en' => 'Community',
        ]);

        ExhibitorCategory::create([
            'name' => 'Littérature',
            'name_en' => 'Literature',
        ]);

        ExhibitorCategory::create([
            'name' => 'Jouets',
            'name_en' => 'Toys',
        ]);

        ExhibitorCategory::create([
            'name' => 'Meubles et décoration',
            'name_en' => 'Furniture & Decor',
        ]);

        ExhibitorCategory::create([
            'name' => 'Accessoires',
            'name_en' => 'Accessories',
        ]);
    }
}
