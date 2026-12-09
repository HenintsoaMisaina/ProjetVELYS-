<?php
/**
 * @var string $locale
 * @var string $pageTitle
 * @var string $pageSubtitle
 * @var array  $profiles
 */
$icons = [
    'user' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />',
    'users' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />',
    'home' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />',
    'globe' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c-1.657 0-3-4.03-3-9s1.343-9 3-9m0 18c1.657 0 3-4.03 3-9s-1.343-9-3-9m-9 9a9 9 0 019-9m-9 9a9 9 0 009 9m9-9a9 9 0 00-9-9m9 9a9 9 0 01-9 9" />',
];

$quoteLink = $locale === 'en' ? '/en/contact' : '/fr/contact';
?>

<!-- Bandeau d'ouverture -->
<section class="relative overflow-hidden bg-[#0B3D5C] text-[#FDF8EE] py-24 px-6">
    <svg class="absolute inset-x-0 bottom-0 w-full h-10 text-[#FDF8EE]" viewBox="0 0 1200 40" preserveAspectRatio="none"
        aria-hidden="true">
        <path
            d="M0 20 Q 30 0 60 20 T 120 20 T 180 20 T 240 20 T 300 20 T 360 20 T 420 20 T 480 20 T 540 20 T 600 20 T 660 20 T 720 20 T 780 20 T 840 20 T 900 20 T 960 20 T 1020 20 T 1080 20 T 1140 20 T 1200 20 V40 H0 Z"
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

<!-- Les 4 profils de voyage -->
<section class="bg-[#FDF8EE] py-20 px-6">
    <div class="max-w-6xl mx-auto grid gap-10 md:grid-cols-2">
        <?php foreach ($profiles as $profile): ?>
            <article
                class="relative bg-white rounded-2xl shadow-sm border border-[#0B3D5C]/10 overflow-hidden flex flex-col">
                <div class="aspect-[16/9] bg-[#0B3D5C]/5 flex items-center justify-center">
                    <img src="/assets/images/travels/<?= htmlspecialchars($profile['slug']) ?>.jpg"
                        alt="<?= htmlspecialchars($profile['title']) ?>" class="w-full h-full object-cover" loading="lazy">
                </div>

                <div class="p-8 flex flex-col flex-1">
                    <div class="flex items-center gap-3 mb-3">
                        <span
                            class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-[#D9B45C]/15 text-[#0B3D5C]">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                class="w-5 h-5">
                                <?= $icons[$profile['icon']] ?? '' ?>
                            </svg>
                        </span>
                        <h2 class="font-script text-2xl text-[#0B3D5C]"><?= htmlspecialchars($profile['title']) ?></h2>
                    </div>

                    <p class="text-[#0B3D5C] font-medium mb-3"><?= htmlspecialchars($profile['subtitle']) ?></p>
                    <p class="text-[#0B3D5C]/80 leading-relaxed mb-5"><?= htmlspecialchars($profile['text']) ?></p>

                    <ul class="space-y-2 mb-6">
                        <?php foreach ($profile['bullets'] as $bullet): ?>
                            <li class="flex items-start gap-2 text-sm text-[#0B3D5C]/80">
                                <span class="mt-1 w-1.5 h-1.5 rounded-full bg-[#D9B45C] shrink-0"></span>
                                <span><?= htmlspecialchars($bullet) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <a href="<?= htmlspecialchars($quoteLink) ?>?profil=<?= htmlspecialchars($profile['slug']) ?>"
                        class="mt-auto inline-flex items-center justify-center gap-2 rounded-full border border-[#0B3D5C] px-6 py-3 text-sm font-medium text-[#0B3D5C] hover:bg-[#0B3D5C] hover:text-[#FDF8EE] transition-colors">
                        <?= htmlspecialchars($profile['cta']) ?> →
                    </a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<!-- Appel final -->
<section class="bg-[#0B3D5C] text-[#FDF8EE] py-16 px-6 text-center">
    <h2 class="font-script text-3xl text-[#D9B45C] mb-4">
        <?= $locale === 'en' ? 'Which way do you travel?' : 'Et vous, quelle est votre façon de voyager ?' ?>
    </h2>
    <a href="<?= htmlspecialchars($quoteLink) ?>"
        class="inline-flex items-center gap-2 rounded-full bg-[#D9B45C] text-[#0B3D5C] px-8 py-3 font-medium hover:bg-[#D9B45C]/90 transition-colors">
        <?= $locale === 'en' ? 'Request my personalised quote' : 'Demander mon devis personnalisé' ?>
    </a>
</section>