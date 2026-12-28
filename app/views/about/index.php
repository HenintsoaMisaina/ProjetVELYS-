<?php
$locale = $locale ?? 'fr';
?>

<div class="bg-[#fbf8f1] text-[#12303f]">

    <!-- HERO -->
    <section class="relative overflow-hidden flex min-h-[75vh] items-center overflow-hidden bg-[#06415f]">
        <svg class="absolute inset-x-0 bottom-0 w-full h-10 text-[#FDF8EE]" viewBox="0 0 1200 40" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 20 Q 30 0 60 20 T 120 20 T 180 20 T 240 20 T 300 20 T 360 20 T 420 20 T 480 20 T 540 20 T 600 20 T 660 20 T 720 20 T 780 20 T 840 20 T 900 20 T 960 20 T 1020 20 T 1080 20 T 1140 20 T 1200 20 V40 H0 Z"
                fill="currentColor" fill-opacity="0.08" />
        </svg>
        <div class="absolute inset-0">
            <img src="/assets/images/about/hero.jpg" alt="<?= htmlspecialchars($t['about.hero_alt']) ?>"
                class="h-full w-full object-cover opacity-60">
            <div class="absolute inset-0 bg-gradient-to-r from-[#06415f]/90 via-[#06415f]/50 to-transparent"></div>
        </div>

        <div class="relative z-10 mx-auto w-full max-w-7xl px-6 py-24 md:px-12">

            <div class="max-w-3xl">

                <span class="mb-6 block text-sm font-semibold uppercase tracking-[0.35em] text-[#d2a94f]">
                    <?= htmlspecialchars($t['about.eyebrow']) ?>
                </span>

                <h1 class="mb-8 text-5xl font-light leading-tight text-white md:text-7xl lg:text-8xl">
                    <?= $t['about.hero_title'] ?>
                </h1>

                <div class="mb-8 h-[2px] w-20 bg-[#d2a94f]"></div>

                <p class="max-w-xl text-lg leading-relaxed text-white/85 md:text-xl">
                    <?= htmlspecialchars($t['about.hero_text']) ?>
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
                    <img src="/assets/images/about/story.jpg" alt="<?= htmlspecialchars($t['about.story_alt']) ?>"
                        class="h-[450px] w-full object-cover transition duration-700 hover:scale-105 md:h-[600px]">
                </div>

                <div class="absolute -bottom-8 -right-4 hidden bg-[#d2a94f] p-8 text-white md:block">
                    <span class="block text-4xl font-light">VELYS</span>
                    <span class="text-xs uppercase tracking-[0.25em]">Travel & Experiences</span>
                </div>

            </div>


            <div class="lg:pl-8">

                <span class="mb-5 block text-xs font-semibold uppercase tracking-[0.3em] text-[#d2a94f]">
                    <?= htmlspecialchars($t['about.story_label']) ?>
                </span>

                <h2 class="mb-8 text-3xl font-light leading-snug md:text-5xl">
                    <?= htmlspecialchars($t['about.story_title']) ?>
                </h2>

                <div class="mb-8 h-[2px] w-16 bg-[#d2a94f]"></div>

                <div class="space-y-6 text-base leading-8 text-[#12303f]/75">

                    <p>
                        <?= htmlspecialchars($t['about.story_p1']) ?>
                    </p>

                    <p>
                        <?= htmlspecialchars($t['about.story_p2']) ?>
                    </p>

                    <p class="font-medium text-[#06415f]">
                        <?= htmlspecialchars($t['about.story_p3']) ?>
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
                    <?= htmlspecialchars($t['about.values_label']) ?>
                </span>

                <h2 class="text-4xl font-light leading-tight md:text-6xl">
                    <?= $t['about.values_title'] ?>
                </h2>

            </div>


            <div class="grid gap-x-12 gap-y-14 md:grid-cols-2 lg:grid-cols-3">

                <?php foreach ($t['about.values'] as $value): ?>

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
                <?= htmlspecialchars($t['about.commitment_label']) ?>
            </span>

            <h2 class="mb-8 text-4xl font-light leading-tight text-white md:text-6xl">
                <?= htmlspecialchars($t['about.commitment_title']) ?>
            </h2>

            <div class="mx-auto mb-8 h-[2px] w-20 bg-[#d2a94f]"></div>

            <p class="mx-auto mb-12 max-w-2xl text-lg leading-8 text-white/75">
                <?= htmlspecialchars($t['about.commitment_text']) ?>
            </p>

            <a href="/<?= $locale ?>/contact"
                class="group inline-flex items-center gap-4 border border-[#d2a94f] px-8 py-4 text-sm font-medium text-white transition duration-300 hover:bg-[#d2a94f] hover:text-[#06415f]">
                <span><?= htmlspecialchars($t['about.cta']) ?></span>

                <span class="transition-transform duration-300 group-hover:translate-x-2">
                    →
                </span>
            </a>

        </div>

    </section>

</div>