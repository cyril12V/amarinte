<?php

namespace App\Http\Controllers\NousChoisir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reference;
use App\Models\IntroSection;
use App\Models\ReferenceIntro;

class ReferencesController extends Controller
{
    public function index()
    {
        // Récupération de la section d'introduction publiée
        $introSection = IntroSection::where('page', 'references')
                                    ->where('status', 'publié')
                                    ->first();
        
        // Récupération des références actives, triées par ordre
        $references = Reference::where('is_active', true)
                              ->orderBy('order')
                              ->get();
                              
        $referenceIntro = ReferenceIntro::where('is_active', true)->first();
            
        return view('nous-choisir.references', [
            'introSection' => $introSection,
            'references' => $references,
            'referenceIntro' => $referenceIntro,
        ]);
    }
}
