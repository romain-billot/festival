<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Exhibitor;
use App\Models\Location;
use App\Models\Market;
use App\Models\Spot;
use App\Models\SpotApplication;
use Illuminate\Database\Seeder;
use function rand;

class LocalEnvironmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @throws \Exception
     */
    public function run(): void
    {
        $this->createMarketWithApplications();
        $this->call(DefaultContractTemplateSeeder::class);
    }

    protected function createMarketWithApplications(): void
    {
        $startDate = now()->addMonths(6)->setHour(10)->setMinute(0)->setSecond(0);
        $endDate = $startDate->copy()->addHours(8);
        $registrationEnd = $startDate->copy()->subDays(8);
        $confirmationEnd = $startDate->copy()->subDays(1);
        $location = Location::factory()->create([
            'name' => 'Bain Mathieu',
            'address' => '2915 Rue Ontario E, Montréal, QC H2K 1X7',
            'description' => "Ouverture des portes pour l'installation à 8h",
            'description_en' => 'Opening doors for installation at 8h am',
            'notes' => 'Contacter Jean Marc pour avoir des informations',
        ]);
        $location->locationPlans()->create([
            'name' => 'Plan',
            'image' => 'images/locations/plans/xt32n3zQKyfZhDfM62XiwF4Cx8TRb61DSExBdHYZ.jpg',
        ]);

        $market = Market::factory()->create([
            'name' => 'Festival Jouissif Montréal – 3e édition',
            'location_id' => $location->id,
            'location_price' => 1000,
            'start_date' => $startDate->format('Y-m-d H:i'),
            'end_date' => $endDate,
            'registration_deadline' => $registrationEnd,
            'confirmation_deadline' => $confirmationEnd,
            'image' => 'images/markets/ASh3Tocqq3qFcKokkxgpwhdXBaaib8ui7lUxnQap.jpg',
            'description' => 'Les 3 et 4 mai 2025, le Festival Jouissif Montréal revient en force pour une troisième édition au Bain Mathieu (2915 Ontario Est, Montréal, QC). Cette édition promet d’être encore plus immersive et participative, avec plus de 50 exposant.es, des ateliers captivants, des espaces thématiques et immersifs, ainsi qu’une grande soirée spéciale le samedi soir qui repoussera les limites de l’émerveillement.',
            'description_en' => 'On May 3rd and 4th, 2025, the Jouissif Montréal Festival returns in full force for its third edition at Bain Mathieu (2915 Ontario East, Montréal, QC). This edition promises to be even more immersive and participatory, with over 50 exhibitors, captivating workshops, themed and immersive spaces, and a spectacular Saturday night event that will push the boundaries of wonder.',
            'spots_information' => 'À noter que tous les espaces dans la salle principale (sauf La Cache) devront être démonter entre les deux journées pour la soirée. Des bénévoles seront disponibles sur place pour vous aider et vous pouvez déposer votre matériel dans la pièce La cache. Elle sera fermée et surveillée pendant la soirée. ',
            'spots_information_en' => 'Please note that all spaces in the main hall (except La Cache) must be dismantled between the two days for the evening event. Volunteers will be on-site to assist you, and you may store your materials in the La Cache room, which will be locked and supervised during the evening.',
            'workshops_information' => 'Nous recherchons des ateliers interactifs et éducatifs autour des thématiques de la sexualité positive, du consentement, de l\'art érotique et du bien-être. Les ateliers peuvent durer de 30 à 90 minutes et doivent être accessibles à un public adulte de tous niveaux. Un espace dédié avec chaises, tables et système audio sera mis à disposition. Privilégiez les formats participatifs et inclusifs.',
            'workshops_information_en' => 'We are looking for interactive and educational workshops around themes of positive sexuality, consent, erotic art, and well-being. Workshops can last from 30 to 90 minutes and must be accessible to an adult audience of all levels. A dedicated space with chairs, tables, and audio system will be provided. Favor participatory and inclusive formats.',
            'performers_information' => 'Pour la grande soirée du samedi, nous recherchons des artistes (burlesque, cabaret, drag, performance art, musique live) qui célèbrent la diversité corporelle, l\'expression artistique érotique et la créativité. Les performances peuvent durer de 10 à 15 minutes.',
            'performers_information_en' => 'For the grand Saturday evening event, we are seeking artists (burlesque, cabaret, drag, performance art, live music) who celebrate body diversity, erotic artistic expression, and creativity. Performances can last from 10 to 30 minutes.',
            'notes' => 'Todos',
            'published_at' => now(),
        ]);

        $spots = [
            Spot::create([
                'market_id' => $market->id,
                'capacity' => 10,
                'name' => 'Espace Gallerie (7x4 pieds) Rose',
                'description' => "Inclut table 6x2 pieds, 2 chaises, système de mur d'accroche avec fils",
                'description_en' => 'Includes table 6x2 feet, 2 chairs, accroche system with fillets',
                'price' => 350,
            ]),

            Spot::create([
                'market_id' => $market->id,
                'capacity' => 10,
                'name' => 'Espace Premium (7x4 pieds) Brun',
                'description' => 'Inclut table 6x2 pieds et 2 chaises',
                'description_en' => 'Includes table 6x2 feet and 2 chairs',
                'price' => 350,
            ]),

            Spot::create([
                'market_id' => $market->id,
                'capacity' => 10,
                'name' => 'Espace artistes centrale  (7x4 pieds) Jaune',
                'description' => 'Inclut table 6x2 pieds et 2 chaises',
                'description_en' => 'Includes table 6x2 feet and 2 chairs',
                'price' => 350,
            ]),
            Spot::create([
                'market_id' => $market->id,
                'capacity' => 10,
                'name' => 'Espace Artisan (6x4 pieds, La Cache) Turquoise',
                'description' => 'Inclut table 6x2 pieds et 2 chaises',
                'description_en' => 'Includes table 6x2 feet and 2 chairs',
                'price' => 190,
            ]),

            Spot::create([
                'market_id' => $market->id,
                'capacity' => 10,
                'name' => 'Espace Emergent  (6x4 pieds, La Cache)',
                'description' => 'RÉSERVÉ à ceux qui participent pour la première fois à notre événement.',
                'description_en' => 'RESERVED for those who participate for the first time to our event.',
                'price' => 120,
            ]),

            Spot::create([
                'market_id' => $market->id,
                'capacity' => 10,
                'name' => 'Espace Communautaire',
                'description' => 'Inclut table 6x2 pieds et 2 chaises',
                'description_en' => 'Includes table 6x2 feet and 2 chairs',
                'price' => 0,
            ]),
        ];

        $exhibitors = Exhibitor::factory(20)->create();

        foreach ($exhibitors as $exhibitor) {
            SpotApplication::factory()->create([
                'application_id' => Application::factory()->create([
                    'market_id' => $market->id,
                    'exhibitor_id' => $exhibitor->id,
                    'seen_by_admin_at' => now(),
                    'type' => 'spot',
                ]),
                'spot_id' => $spots[rand(0, 5)]->id,
            ]);

            $exhibitor->exhibitorCategories()->attach(rand(1, 7));
        }
    }
}
