<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ReferenceIntro;

class ReferenceIntroSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ReferenceIntro::create([
            'title' => 'Nos Références',
            'content' => 'Découvrez quelques-unes de nos réalisations et les témoignages de nos clients. Ces références témoignent de notre expertise et de notre engagement envers l\'excellence.',
            'is_active' => true,
        ]);
    }
}