<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ExhibitorCategorySeeder::class,
            SettingsSeeder::class,
        ]);

        if (app()->environment('local', 'staging')) {
            $this->call([LocalEnvironmentSeeder::class]);
        }
    }
}
