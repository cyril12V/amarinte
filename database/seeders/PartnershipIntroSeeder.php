<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PartnershipIntro;

class PartnershipIntroSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PartnershipIntro::create([
            'title' => 'Nos Partenaires',
            'content' => 'Nous travaillons avec des partenaires de confiance qui partagent nos valeurs et notre vision de l\'excellence. Ces collaborations nous permettent d\'offrir des solutions complètes et innovantes à nos clients.',
            'is_active' => true,
        ]);
    }
}