<?php

namespace App\Controllers;

use App\Services\Database;
use Flight;

/**
 * Page "Pourquoi VELYS" (/fr/pourquoi-velys — /en/why-velys)
 * Présente les 4 arguments de différenciation de l'agence.
 */
class WhyVelysController
{
    public function index(string $locale = 'fr'): void
    {
        $data = [
            'locale' => $locale,
            'lang' => $locale,
            'pageTitle' => $locale === 'en'
                ? 'Why travel with VELYS Travel?'
                : 'Pourquoi partir avec VELYS Travel ?',
            'pageSubtitle' => $locale === 'en'
                ? 'Because a successful trip is one where you had nothing to carry, except your suitcases.'
                : "Parce qu'un voyage réussi, c'est un voyage où vous n'avez rien eu à porter, sauf vos valises.",
            'reasons' => $this->getReasons($locale),
        ];

        Flight::render('why-velys/index', $data, 'content');
        Flight::render('layout/main', $data);
    }

    /**
     * Contenu statique V1 (4 arguments fixes).
     * En V2, ce contenu pourra venir d'une table `why_velys_items`.
     */
    private function getReasons(string $locale): array
    {
        if ($locale === 'en') {
            return [
                [
                    'icon' => 'sparkles',
                    'title' => 'Tailor-made trips, built around your wishes and your budget',
                    'text' => "No fixed catalogue. We start from what you love and what you want to spend, then build the best possible experience within that frame. A small budget deserves just as much care as a big one.",
                ],
                [
                    'icon' => 'heart',
                    'title' => 'Emotions, beyond the sights',
                    'text' => "Seeing a place is good. Living it is better. We look for the moments that make the difference: an encounter, a table, a view, an experience you would not have found on your own.",
                ],
                [
                    'icon' => 'user-circle',
                    'title' => 'Human support, before, during and after',
                    'text' => "An advisor who knows your file, who answers you and stays reachable throughout your stay. Here, no anonymous platform: a real person, by your side.",
                ],
                [
                    'icon' => 'shield-check',
                    'title' => 'A unique know-how in personalised support',
                    'text' => 'We anticipate, we check, we coordinate. Your only mission: enjoy yourself.',
                ],
            ];
        }

        return [
            [
                'icon' => 'sparkles',
                'title' => 'Des voyages sur mesure, selon vos envies et votre budget',
                'text' => "Pas de catalogue imposé. Nous partons de ce que vous aimez et de ce que vous souhaitez dépenser, puis nous construisons la meilleure expérience possible dans ce cadre. Un petit budget mérite autant d'attention qu'un grand.",
            ],
            [
                'icon' => 'heart',
                'title' => 'Des émotions, au-delà des découvertes',
                'text' => "Voir un lieu, c'est bien. Le vivre, c'est mieux. Nous cherchons les moments qui font la différence : une rencontre, une table, une vue, une expérience que vous n'auriez pas trouvée seul.",
            ],
            [
                'icon' => 'user-circle',
                'title' => 'Un accompagnement humain, avant, pendant et après',
                'text' => "Un conseiller qui connaît votre dossier, qui vous répond et qui reste joignable pendant votre séjour. Ici, pas de plateforme anonyme : une vraie personne, à vos côtés.",
            ],
            [
                'icon' => 'shield-check',
                'title' => "Un savoir-faire unique dans l'accompagnement personnalisé",
                'text' => 'Nous anticipons, nous vérifions, nous coordonnons. Votre seule mission : profiter.',
            ],
        ];
    }
}
