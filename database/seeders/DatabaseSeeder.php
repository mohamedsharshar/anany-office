<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
            UserSeeder::class,
            HomeSettingsSeeder::class,
            ServiceSeeder::class,
            IndustrySeeder::class,
            AchievementSeeder::class,
            InvestmentOpportunitySeeder::class,
            FaqSeeder::class,
            KnowledgeCenterSeeder::class,
        ]);
    }
}
