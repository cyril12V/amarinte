<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\IntroSection;

class IntroSectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer ou mettre à jour le texte d'introduction pour la page Partenariats
        IntroSection::updateOrCreate(
            ['page' => 'partnerships'],
            [
                'title' => 'Nos Partenaires',
                'content' => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.</p>',
                'status' => 'publié',
            ]
        );

        // Créer ou mettre à jour le texte d'introduction pour la page Références
        IntroSection::updateOrCreate(
            ['page' => 'references'],
            [
                'title' => 'Nos Références',
                'content' => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>',
                'status' => 'publié',
            ]
        );
    }
}
