<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        Setting::set('company_name', 'Festival Jouissif Montréal');
        Setting::set('company_phone', '438-889-1742');
        Setting::set('company_email', 'info@festivaljouissif.ca');
        Setting::set('contract_signatory_name', 'Alexis Genta');
    }
}
