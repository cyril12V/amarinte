<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AboutPage;

class AboutPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AboutPage::create([
            'biography' => '<p>Annick est née à Phnom Penh, au Cambodge ; après un séjour de deux ans à Bouaké en Côte d\'Ivoire durant son enfance, elle arrive en France. Annick est diplômée de l\'ESCP, après avoir suivi un parcours de trois ans à Oxford, Madrid, Paris.</p><p>Pendant 11 années, elle occupe des postes marketing et commercial dans l\'industrie (Thalès, laboratoires Expanscience) et en agence de publicité santé (Canal55). A partir de 2007, elle rejoint le monde du consulting pour encadrer la production de missions (cabinet Rivière Consult Associés, Grande Armée Conseil), conseillant les entreprises dans les domaines de la stratégie, du marketing et de la communication.</p><p>Depuis 2014, co-fondant et fondant successivement deux cabinets de consulting (All Winds, puis Amarinte), Annick se spécialise dans le conseil en stratégie de développement international, auprès des dirigeants de PME et d\'ETI. Elle a tourné deux MOOC pour les primo-exportateurs pour le compte du Medef ; elle est accréditée comme référente par Stratexio, programme national d\'accélération des entreprises à l\'international, et dans le pool de Consultants experts auprès d\'une grande banque française.</p><p>En parallèle, Annick a été durant quatre ans Maître de Conférences Associé à l\'Université Paris Saclay, où elle a enseigné l\'Environnement économique international, la Stratégie et veille à l\'international, la Communication interculturelle. Par décret du 5 octobre 2021, Annick Svay-Delecroix a été nommée Conseillère du Commerce Extérieur de la France (CCE) pour un mandat de trois ans.</p>',
            'question_1' => 'Que signifie Amarinte ?',
            'answer_1' => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum ac diam sit amet quam vehicula elementum sed sit amet dui. Curabitur non nulla sit amet nisl tempus convallis quis ac lectus. Mauris blandit aliquet elit, eget tincidunt nibh pulvinar a.</p><p>Vivamus suscipit tortor eget felis porttitor volutpat. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae; Donec velit neque, auctor sit amet aliquam vel, ullamcorper sit amet ligula. Proin eget tortor risus. Donec rutrum congue leo eget malesuada.</p>',
            'question_2' => 'Quelle est votre approche ?',
            'answer_2' => '<p>Praesent sapien massa, convallis a pellentesque nec, egestas non nisi. Curabitur aliquet quam id dui posuere blandit. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae; Donec velit neque, auctor sit amet aliquam vel.</p><p>Nulla quis lorem ut libero malesuada feugiat. Quisque velit nisi, pretium ut lacinia in, elementum id enim. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae; Donec velit neque, auctor sit amet aliquam vel.</p>',
            'question_3' => 'Comment définissez-vous votre vision ?',
            'answer_3' => '<p>Sed porttitor lectus nibh. Curabitur arcu erat, accumsan id imperdiet et, porttitor at sem. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin eget tortor risus.</p><p>Mauris blandit aliquet elit, eget tincidunt nibh pulvinar a. Vivamus suscipit tortor eget felis porttitor volutpat. Curabitur non nulla sit amet nisl tempus convallis quis ac lectus. Vestibulum ac diam sit amet quam vehicula elementum sed sit amet dui.</p>',
        ]);
    }
}
