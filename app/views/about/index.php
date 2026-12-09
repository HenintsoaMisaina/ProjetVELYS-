<?php

$locale = $locale ?? 'fr';

$content = [
    'fr' => [
        'eyebrow' => 'NOTRE PHILOSOPHIE',
        'hero_title' => 'More than a trip,<br>an experience.',
        'hero_text' => "Un voyage réussi ne se mesure pas au nombre de kilomètres parcourus. Il se mesure aux émotions qu'on rapporte.",

        'story_label' => 'NOTRE HISTOIRE',
        'story_title' => 'Parce qu’un voyage, c’est bien plus qu’une destination.',
        'story_p1' => "On se souvient rarement de la chambre d'hôtel. On se souvient d'un coucher de soleil partagé, d'un repas où l'on a trop ri, d'une rencontre inattendue au détour d'une ruelle.",
        'story_p2' => "C'est pour ces moments-là que VELYS Travel existe. Nous sommes convaincus que chaque voyageur est unique. Certains veulent tout voir, d'autres ne rien faire. Certains partent pour se retrouver, d'autres pour se retrouver ensemble.",
        'story_p3' => "Notre métier, c'est d'écouter cette envie, puis de la transformer en un séjour qui vous ressemble.",

        'values_label' => 'NOS VALEURS',
        'values_title' => 'Ce qui nous guide,<br>à chaque voyage.',
        'values' => [
            [
                'number' => '01',
                'title' => 'L’écoute',
                'text' => 'Avant de parler destination, nous parlons de vous : vos envies, votre rythme, votre budget.'
            ],
            [
                'number' => '02',
                'title' => 'Le sur-mesure',
                'text' => 'Pas de formule toute faite. Chaque programme est pensé pour la personne ou le groupe qui va le vivre.'
            ],
            [
                'number' => '03',
                'title' => 'L’émotion',
                'text' => 'Nous cherchons ce qui rendra votre voyage inoubliable, au-delà des visites classiques.'
            ],
            [
                'number' => '04',
                'title' => 'La sérénité',
                'text' => 'Nous anticipons et coordonnons chaque détail, pour que vous partiez l’esprit léger.'
            ],
            [
                'number' => '05',
                'title' => 'La présence',
                'text' => 'Un vrai interlocuteur, joignable avant, pendant et après votre séjour.'
            ],
        ],

        'commitment_label' => 'NOTRE ENGAGEMENT',
        'commitment_title' => 'Faire de chaque voyage une expérience qui vous ressemble.',
        'commitment_text' => 'Que vous partiez pour un week-end ou pour deux semaines, seul ou à vingt, nous mettons le même soin à chaque détail. Votre confiance est notre plus beau voyage.',
        'cta' => 'Parlons de votre prochain voyage',
    ],

    'en' => [
        'eyebrow' => 'OUR PHILOSOPHY',
        'hero_title' => 'More than a trip,<br>an experience.',
        'hero_text' => 'A successful journey is not measured by the number of miles travelled, but by the emotions you bring back.',

        'story_label' => 'OUR STORY',
        'story_title' => 'Because travelling is about more than reaching a destination.',
        'story_p1' => 'We rarely remember the hotel room. We remember a shared sunset, a meal filled with laughter, or an unexpected encounter around a street corner.',
        'story_p2' => 'That is why VELYS Travel exists. We believe every traveller is unique. Some want to see everything, others simply want to slow down. Some travel to find themselves, others to reconnect with the people they love.',
        'story_p3' => 'Our job is to listen to what you dream of and turn it into a journey that feels truly yours.',

        'values_label' => 'OUR VALUES',
        'values_title' => 'What guides us,<br>on every journey.',
        'values' => [
            [
                'number' => '01',
                'title' => 'Listening',
                'text' => 'Before discussing destinations, we talk about you: your wishes, your pace and your budget.'
            ],
            [
                'number' => '02',
                'title' => 'Personalisation',
                'text' => 'No standard packages. Every itinerary is designed for the person or group who will experience it.'
            ],
            [
                'number' => '03',
                'title' => 'Emotion',
                'text' => 'We look for what will make your journey unforgettable, beyond the usual sightseeing.'
            ],
            [
                'number' => '04',
                'title' => 'Peace of mind',
                'text' => 'We anticipate and coordinate every detail so you can travel with peace of mind.'
            ],
            [
                'number' => '05',
                'title' => 'Presence',
                'text' => 'A dedicated contact, available before, during and after your stay.'
            ],
        ],

        'commitment_label' => 'OUR COMMITMENT',
        'commitment_title' => 'Making every journey an experience that feels like you.',
        'commitment_text' => 'Whether you are travelling for a weekend or two weeks, alone or with a group of twenty, we give every detail the same care. Your trust is our greatest journey.',
        'cta' => 'Let’s talk about your next journey',
    ],
];

$t = $content[$locale] ?? $content['fr'];

?>

<main class="bg-[#fbf8f1] text-[#12303f]">

    <!-- HERO -->
    <section class="relative flex min-h-[75vh] items-center overflow-hidden bg-[#06415f]">

        <div class="absolute inset-0">
            <img src="/assets/images/about/hero.jpg" alt="Un paysage magnifique au lever du soleil"
                class="h-full w-full object-cover opacity-60">
            <div class="absolute inset-0 bg-gradient-to-r from-[#06415f]/90 via-[#06415f]/50 to-transparent"></div>
        </div>

        <div class="relative z-10 mx-auto w-full max-w-7xl px-6 py-24 md:px-12">

            <div class="max-w-3xl">

                <span class="mb-6 block text-sm font-semibold uppercase tracking-[0.35em] text-[#d2a94f]">
                    <?= htmlspecialchars($t['eyebrow']) ?>
                </span>

                <h1 class="mb-8 text-5xl font-light leading-tight text-white md:text-7xl lg:text-8xl">
                    <?= $t['hero_title'] ?>
                </h1>

                <div class="mb-8 h-[2px] w-20 bg-[#d2a94f]"></div>

                <p class="max-w-xl text-lg leading-relaxed text-white/85 md:text-xl">
                    <?= htmlspecialchars($t['hero_text']) ?>
                </p>

            </div>

        </div>

        <div class="absolute bottom-8 right-8 hidden text-xs uppercase tracking-[0.3em] text-white/60 md:block">
            VELYS TRAVEL
        </div>

    </section>


    <!-- NOTRE HISTOIRE -->
    <section class="px-6 py-24 md:px-12 lg:py-32">

        <div class="mx-auto grid max-w-7xl items-center gap-16 lg:grid-cols-2">

            <div class="relative">

                <div class="overflow-hidden rounded-sm">
                    <img src="/assets/images/about/story.jpg" alt="Un moment de voyage partagé"
                        class="h-[450px] w-full object-cover transition duration-700 hover:scale-105 md:h-[600px]">
                </div>

                <div class="absolute -bottom-8 -right-4 hidden bg-[#d2a94f] p-8 text-white md:block">
                    <span class="block text-4xl font-light">VELYS</span>
                    <span class="text-xs uppercase tracking-[0.25em]">Travel & Experiences</span>
                </div>

            </div>


            <div class="lg:pl-8">

                <span class="mb-5 block text-xs font-semibold uppercase tracking-[0.3em] text-[#d2a94f]">
                    <?= htmlspecialchars($t['story_label']) ?>
                </span>

                <h2 class="mb-8 text-3xl font-light leading-snug md:text-5xl">
                    <?= htmlspecialchars($t['story_title']) ?>
                </h2>

                <div class="mb-8 h-[2px] w-16 bg-[#d2a94f]"></div>

                <div class="space-y-6 text-base leading-8 text-[#12303f]/75">

                    <p>
                        <?= htmlspecialchars($t['story_p1']) ?>
                    </p>

                    <p>
                        <?= htmlspecialchars($t['story_p2']) ?>
                    </p>

                    <p class="font-medium text-[#06415f]">
                        <?= htmlspecialchars($t['story_p3']) ?>
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- NOS VALEURS -->
    <section class="bg-white px-6 py-24 md:px-12 lg:py-32">

        <div class="mx-auto max-w-7xl">

            <div class="mb-16 max-w-2xl">

                <span class="mb-5 block text-xs font-semibold uppercase tracking-[0.3em] text-[#d2a94f]">
                    <?= htmlspecialchars($t['values_label']) ?>
                </span>

                <h2 class="text-4xl font-light leading-tight md:text-6xl">
                    <?= $t['values_title'] ?>
                </h2>

            </div>


            <div class="grid gap-x-12 gap-y-14 md:grid-cols-2 lg:grid-cols-3">

                <?php foreach ($t['values'] as $value): ?>

                    <article class="group border-t border-[#d2a94f]/50 pt-7 transition duration-300 hover:-translate-y-2">

                        <span class="mb-8 block text-sm font-medium tracking-widest text-[#d2a94f]">
                            <?= htmlspecialchars($value['number']) ?>
                        </span>

                        <h3 class="mb-4 text-2xl font-medium text-[#06415f]">
                            <?= htmlspecialchars($value['title']) ?>
                        </h3>

                        <p class="leading-7 text-[#12303f]/65">
                            <?= htmlspecialchars($value['text']) ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            </div>

        </div>

    </section>


    <!-- NOTRE ENGAGEMENT -->
    <section class="relative overflow-hidden bg-[#06415f] px-6 py-28 text-center md:px-12 lg:py-36">

        <div class="absolute inset-0 opacity-10">
            <img src="/assets/images/about/commitment.jpg" alt="" class="h-full w-full object-cover">
        </div>

        <div class="relative z-10 mx-auto max-w-4xl">

            <span class="mb-6 block text-xs font-semibold uppercase tracking-[0.3em] text-[#d2a94f]">
                <?= htmlspecialchars($t['commitment_label']) ?>
            </span>

            <h2 class="mb-8 text-4xl font-light leading-tight text-white md:text-6xl">
                <?= htmlspecialchars($t['commitment_title']) ?>
            </h2>

            <div class="mx-auto mb-8 h-[2px] w-20 bg-[#d2a94f]"></div>

            <p class="mx-auto mb-12 max-w-2xl text-lg leading-8 text-white/75">
                <?= htmlspecialchars($t['commitment_text']) ?>
            </p>

            <a href="/<?= $locale ?>/contact"
                class="group inline-flex items-center gap-4 border border-[#d2a94f] px-8 py-4 text-sm font-medium text-white transition duration-300 hover:bg-[#d2a94f] hover:text-[#06415f]">
                <span><?= htmlspecialchars($t['cta']) ?></span>

                <span class="transition-transform duration-300 group-hover:translate-x-2">
                    →
                </span>
            </a>

        </div>

    </section>

</main>