<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Excellence;

class ExcellenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $excellences = [
            [
                'title' => 'Profondeur de champ',
                'description' => 'Notre équipe pluridisciplinaire possède une connaissance inégalée des marchés internationaux et des dynamiques transculturelles. Nous apportons des insights stratégiques qui vous permettent de prendre des décisions éclairées et optimales pour votre développement.',
                'icon' => 'pointexcellence/profondeur_de_champ.png',
                'order' => 1,
                'status' => true,
            ],
            [
                'title' => 'Solutions actionnables',
                'description' => 'Chaque entreprise est unique, c\'est pourquoi nous concevons des stratégies personnalisées qui s\'alignent parfaitement avec vos objectifs et votre culture d\'entreprise. Nos approches sur mesure garantissent une mise en œuvre efficace et des résultats tangibles.',
                'icon' => 'pointexcellence/solutions_actionnables.png',
                'order' => 2,
                'status' => true,
            ],
            [
                'title' => 'R&D permanente',
                'description' => 'Nous investissons continuellement dans la recherche et le développement de nouvelles méthodologies. Notre veille active des tendances internationales nous permet de vous proposer des solutions innovantes et adaptées aux évolutions du marché.',
                'icon' => 'pointexcellence/r&d_permanente.png',
                'order' => 3,
                'status' => true,
            ],
        ];

        foreach ($excellences as $excellence) {
            Excellence::create($excellence);
        }
    }
}
