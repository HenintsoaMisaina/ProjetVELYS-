<?php

namespace App\Controllers;

use App\Services\Database;

use Flight;

/**
 * Page "Des voyages à votre image" (/fr/voyages — /en/travels)
 * Présente les 4 profils de voyage proposés par VELYS Travel.
 */
class TravelController
{
    public function index(string $locale = 'fr'): void
    {
        $data = [
            'locale' => $locale,
            'lang' => $locale,
            'pageTitle' => $locale === 'en'
                ? 'Because everyone travels their own way — VELYS Travel'
                : 'Parce que chacun voyage à sa manière — VELYS Travel',
            'pageSubtitle' => $locale === 'en'
                ? 'Solo, as a couple, as a family or in a group: there is no single right way to travel. There is yours.'
                : "Seul, à deux, en tribu ou en bande : il n'existe pas une bonne façon de voyager. Il y a la vôtre.",
            'profiles' => $this->getTravelProfiles($locale),
        ];

        Flight::render('travels/index', $data, 'content');
        Flight::render('layout/main', $data);
    }

    /**
     * Contenu statique V1 (4 profils fixes).
     * En V2, ces données pourront venir d'une table `travel_profiles`.
     */
    private function getTravelProfiles(string $locale): array
    {
        if ($locale === 'en') {
            return [
                [
                    'slug' => 'solo',
                    'icon' => 'user',
                    'title' => 'Travelling solo',
                    'subtitle' => 'The luxury of taking time for yourself.',
                    'text' => "Want to catch your breath, discover the world at your own pace, or treat yourself to a real break? Solo travel is a rare kind of freedom. We help you live it with peace of mind: places where you feel good, activities where you meet fellow travellers, and a contact reachable at all times.",
                    'bullets' => [
                        'An itinerary at your own pace',
                        'Safe, welcoming places',
                        'Activities to meet other travellers',
                        'Support throughout your stay',
                    ],
                    'cta' => 'Imagine my solo getaway',
                ],
                [
                    'slug' => 'amis',
                    'icon' => 'users',
                    'title' => 'Getting away with friends',
                    'subtitle' => 'The best memories are made together.',
                    'text' => "A destination to discover, activities to share, evenings you'll talk about for years. Among friends, travel becomes a collective adventure. But organising it for the whole group is often complicated. We take care of everything, so everyone can fully enjoy every moment.",
                    'bullets' => [
                        'A programme everyone in the group will love',
                        'Accommodation to stay together',
                        'Fun activities and great tables',
                        'Organisation with zero hassle',
                    ],
                    'cta' => 'Plan our getaway',
                ],
                [
                    'slug' => 'famille',
                    'icon' => 'home',
                    'title' => 'Travelling as a family',
                    'subtitle' => 'A holiday that pleases everyone.',
                    'text' => "The little ones want to play, the teens want action, the parents dream of rest, and the grandparents of a bit of comfort. We design stays that take into account everyone's wishes, pace and comfort. The result: peaceful holidays, and memories for the whole family.",
                    'bullets' => [
                        'Family-friendly accommodation',
                        'Simple, comfortable transfers',
                        'Activities for all ages',
                        'Balanced days between exploring and resting',
                    ],
                    'cta' => 'Plan our family holiday',
                ],
                [
                    'slug' => 'groupe',
                    'icon' => 'globe',
                    'title' => 'Travelling in a group',
                    'subtitle' => 'A shared adventure, without the logistics.',
                    'text' => "Association, club, colleagues, community or a big family event: travelling with many people takes solid organisation. We offer organised trips with coordinated programmes and services. You enjoy the experience together, we handle the logistics.",
                    'bullets' => [
                        'A ready-made shared programme',
                        'Bookings for the whole group',
                        'Transfers and on-site coordination',
                        'A single point of contact',
                    ],
                    'cta' => 'Request a group quote',
                ],
            ];
        }

        return [
            [
                'slug' => 'solo',
                'icon' => 'user',
                'title' => 'Voyager en solo',
                'subtitle' => 'Le luxe de prendre du temps pour soi.',
                'text' => "Vous avez envie de souffler, de découvrir le monde à votre rythme ou de vous offrir une vraie parenthèse ? Le voyage en solo est une liberté rare. Nous vous aidons à la vivre sereinement : des hébergements où l'on se sent bien, des activités où l'on fait de belles rencontres, et un contact joignable à tout moment.",
                'bullets' => [
                    'Un itinéraire à votre rythme',
                    'Des lieux sûrs et accueillants',
                    'Des activités pour rencontrer d\'autres voyageurs',
                    'Une assistance pendant tout le séjour',
                ],
                'cta' => 'Imaginer mon escapade en solo',
            ],
            [
                'slug' => 'amis',
                'icon' => 'users',
                'title' => "S'évader entre amis",
                'subtitle' => 'Les meilleurs souvenirs se vivent ensemble.',
                'text' => "Une destination à découvrir, des activités à partager, des soirées dont on parlera longtemps. Entre amis, le voyage devient une aventure collective. Mais organiser pour toute la bande, c'est souvent compliqué. Nous nous chargeons de tout, pour que chacun profite pleinement de chaque instant.",
                'bullets' => [
                    'Un programme qui plaît à tout le groupe',
                    'Des hébergements pour être ensemble',
                    'Des activités fun et des bonnes tables',
                    'Une organisation sans prise de tête',
                ],
                'cta' => 'Organiser notre escapade',
            ],
            [
                'slug' => 'famille',
                'icon' => 'home',
                'title' => 'Partir en famille',
                'subtitle' => 'Des vacances qui font plaisir à tout le monde.',
                'text' => "Les plus petits veulent jouer, les ados veulent de l'action, les parents rêvent de repos, et les grands-parents d'un peu de confort. Nous imaginons des séjours qui tiennent compte des envies, du rythme et du confort de chacun. Résultat : des vacances sereines, et des souvenirs pour toute la famille.",
                'bullets' => [
                    'Des hébergements adaptés aux familles',
                    'Des trajets simples et confortables',
                    'Des activités pour tous les âges',
                    'Des journées équilibrées entre découvertes et repos',
                ],
                'cta' => 'Préparer nos vacances en famille',
            ],
            [
                'slug' => 'groupe',
                'icon' => 'globe',
                'title' => 'Voyager en groupe',
                'subtitle' => "L'aventure collective, l'organisation en moins.",
                'text' => "Association, club, collègues, communauté ou grand événement familial : voyager à plusieurs demande une organisation solide. Nous proposons des voyages organisés avec des programmes et des prestations coordonnés. Vous profitez ensemble de l'expérience, nous gérons la logistique.",
                'bullets' => [
                    'Un programme commun clé en main',
                    'Les réservations pour tout le groupe',
                    'Les transferts et la coordination sur place',
                    'Un interlocuteur unique',
                ],
                'cta' => 'Demander un devis groupe',
            ],
        ];
    }
}

// npm run dev