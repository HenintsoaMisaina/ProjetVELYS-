<?php
/**
 * @var string $locale
 * @var string $pageTitle
 * @var string $pageSubtitle
 * @var array  $reasons
 */
$icons = [
    'sparkles'      => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456z" />',
    'heart'         => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />',
    'user-circle'   => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z" />',
    'shield-check'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.75h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />',
];

$quoteLink = $locale === 'en' ? '/en/contact' : '/fr/contact';
?>

<!-- Bandeau d'ouverture -->
<section class="relative overflow-hidden bg-[#0B3D5C] text-[#FDF8EE] py-24 px-6">
    <svg class="absolute inset-x-0 bottom-0 w-full h-10 text-[#FDF8EE]" viewBox="0 0 1200 40" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 20 Q 30 0 60 20 T 120 20 T 180 20 T 240 20 T 300 20 T 360 20 T 420 20 T 480 20 T 540 20 T 600 20 T 660 20 T 720 20 T 780 20 T 840 20 T 900 20 T 960 20 T 1020 20 T 1080 20 T 1140 20 T 1200 20 V40 H0 Z"
              fill="currentColor" fill-opacity="0.08" />
    </svg>

    <div class="relative max-w-4xl mx-auto text-center">
        <p class="uppercase tracking-[0.2em] text-sm text-[#D9B45C] mb-4">
            VELYS TRAVEL
        </p>
        <h1 class="font-script text-4xl md:text-5xl text-[#D9B45C] mb-6">
            <?= htmlspecialchars($pageTitle) ?>
        </h1>
        <p class="text-lg md:text-xl text-[#FDF8EE]/90 max-w-2xl mx-auto">
            <?= htmlspecialchars($pageSubtitle) ?>
        </p>
    </div>
</section>

<!-- Les 4 arguments -->
<section class="bg-[#FDF8EE] py-20 px-6">
    <div class="max-w-5xl mx-auto grid gap-10 md:grid-cols-2">
        <?php foreach ($reasons as $reason): ?>
            <article class="flex gap-5 bg-white rounded-2xl shadow-sm border border-[#0B3D5C]/10 p-8">
                <span class="shrink-0 inline-flex items-center justify-center w-12 h-12 rounded-full bg-[#D9B45C]/15 text-[#0B3D5C]">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-6 h-6">
                        <?= $icons[$reason['icon']] ?? '' ?>
                    </svg>
                </span>
                <div>
                    <h2 class="font-script text-2xl text-[#0B3D5C] mb-2"><?= htmlspecialchars($reason['title']) ?></h2>
                    <p class="text-[#0B3D5C]/80 leading-relaxed"><?= htmlspecialchars($reason['text']) ?></p>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<!-- Appel final -->
<section class="bg-[#0B3D5C] text-[#FDF8EE] py-16 px-6 text-center">
    <h2 class="font-script text-3xl text-[#D9B45C] mb-4">
        <?= $locale === 'en' ? 'Ready to travel your way?' : 'Prêt à voyager à votre façon ?' ?>
    </h2>
    <a href="<?= htmlspecialchars($quoteLink) ?>"
       class="inline-flex items-center gap-2 rounded-full bg-[#D9B45C] text-[#0B3D5C] px-8 py-3 font-medium hover:bg-[#D9B45C]/90 transition-colors">
        <?= $locale === 'en' ? 'Request my personalised quote' : 'Demander mon devis personnalisé' ?>
    </a>
</section>
