<?php
// Variables reçues : $t (traductions), $lang ('fr' ou 'en')
$e = fn(string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
?>
<div class="bg-[#FDF8EE] text-[#0B3D5C] pb-20">

    <!-- header / navigation : à ajouter plus tard (layout commun) -->

    <!-- NOTE AGENCE : les réponses entre crochets [ ] sont à confirmer par l'agence avant publication -->

    <div class="relative bg-[#0B3D5C] text-[#D9B45C]">
        <svg class="absolute inset-x-0 bottom-0 w-full h-10 text-[#FDF8EE]" viewBox="0 0 1200 40" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 20 Q 30 0 60 20 T 120 20 T 180 20 T 240 20 T 300 20 T 360 20 T 420 20 T 480 20 T 540 20 T 600 20 T 660 20 T 720 20 T 780 20 T 840 20 T 900 20 T 960 20 T 1020 20 T 1080 20 T 1140 20 T 1200 20 V40 H0 Z"
                fill="currentColor" fill-opacity="0.08" />
        </svg>
        <h1 class="font-script text-4xl md:text-5xl text-center py-24 px-6 mb-16"><?= $e($t['faq.h1']) ?></h1>
    </div>

    <!-- Astuce : ajouter l'attribut "open" sur un <details> pour l'afficher déplié -->

    <details class="w-[calc(100%-3rem)] max-w-3xl mx-auto mb-4 rounded-2xl bg-white text-[#0B3D5C] border border-[#0B3D5C]/10 shadow-sm p-6">
        <summary class="cursor-pointer font-medium text-lg marker:text-[#D9B45C]"><?= $e($t['faq.q1.q']) ?></summary>
        <p class="mt-3 leading-relaxed text-[#0B3D5C]/80"><?= $e($t['faq.q1.a']) ?></p>
    </details>

    <details class="w-[calc(100%-3rem)] max-w-3xl mx-auto mb-4 rounded-2xl bg-white text-[#0B3D5C] border border-[#0B3D5C]/10 shadow-sm p-6">
        <summary class="cursor-pointer font-medium text-lg marker:text-[#D9B45C]"><?= $e($t['faq.q2.q']) ?></summary>
        <p class="mt-3 leading-relaxed text-[#0B3D5C]/80"><?= $e($t['faq.q2.a']) ?></p>
    </details>

    <details class="w-[calc(100%-3rem)] max-w-3xl mx-auto mb-4 rounded-2xl bg-white text-[#0B3D5C] border border-[#0B3D5C]/10 shadow-sm p-6">
        <summary class="cursor-pointer font-medium text-lg marker:text-[#D9B45C]"><?= $e($t['faq.q3.q']) ?></summary>
        <p class="mt-3 leading-relaxed text-[#0B3D5C]/80"><?= $e($t['faq.q3.a']) ?></p>
    </details>

    <details class="w-[calc(100%-3rem)] max-w-3xl mx-auto mb-4 rounded-2xl bg-white text-[#0B3D5C] border border-[#0B3D5C]/10 shadow-sm p-6">
        <summary class="cursor-pointer font-medium text-lg marker:text-[#D9B45C]"><?= $e($t['faq.q4.q']) ?></summary>
        <p class="mt-3 leading-relaxed text-[#0B3D5C]/80"><?= $e($t['faq.q4.a']) ?></p>
    </details>

    <details class="w-[calc(100%-3rem)] max-w-3xl mx-auto mb-4 rounded-2xl bg-white text-[#0B3D5C] border border-[#0B3D5C]/10 shadow-sm p-6">
        <summary class="cursor-pointer font-medium text-lg marker:text-[#D9B45C]"><?= $e($t['faq.q5.q']) ?></summary>
        <p class="mt-3 leading-relaxed text-[#0B3D5C]/80"><?= $e($t['faq.q5.a']) ?></p>
    </details>

    <details class="w-[calc(100%-3rem)] max-w-3xl mx-auto mb-4 rounded-2xl bg-white text-[#0B3D5C] border border-[#0B3D5C]/10 shadow-sm p-6">
        <summary class="cursor-pointer font-medium text-lg marker:text-[#D9B45C]"><?= $e($t['faq.q6.q']) ?></summary>
        <p class="mt-3 leading-relaxed text-[#0B3D5C]/80"><?= $e($t['faq.q6.a']) ?> <a href="<?= $e($url['contact']) ?>?type=groupe" class="font-medium underline text-[#0B3D5C] hover:text-[#D9B45C] transition-colors"><?= $e($t['faq.q6.link']) ?></a></p>
    </details>

    <details class="w-[calc(100%-3rem)] max-w-3xl mx-auto mb-4 rounded-2xl bg-white text-[#0B3D5C] border border-[#0B3D5C]/10 shadow-sm p-6">
        <summary class="cursor-pointer font-medium text-lg marker:text-[#D9B45C]"><?= $e($t['faq.q7.q']) ?></summary>
        <!-- À compléter et à décider ensemble -->
        <p class="mt-3 leading-relaxed text-[#0B3D5C]/80"><?= $e($t['faq.q7.a']) ?></p>
    </details>

    <details class="w-[calc(100%-3rem)] max-w-3xl mx-auto mb-4 rounded-2xl bg-white text-[#0B3D5C] border border-[#0B3D5C]/10 shadow-sm p-6">
        <summary class="cursor-pointer font-medium text-lg marker:text-[#D9B45C]"><?= $e($t['faq.q8.q']) ?></summary>
        <p class="mt-3 leading-relaxed text-[#0B3D5C]/80"><?= $e($t['faq.q8.a']) ?></p>
    </details>

    <details class="w-[calc(100%-3rem)] max-w-3xl mx-auto mb-4 rounded-2xl bg-white text-[#0B3D5C] border border-[#0B3D5C]/10 shadow-sm p-6">
        <summary class="cursor-pointer font-medium text-lg marker:text-[#D9B45C]"><?= $e($t['faq.q9.q']) ?></summary>
        <!-- À compléter et à décider ensemble -->
        <p class="mt-3 leading-relaxed text-[#0B3D5C]/80"><?= $e($t['faq.q9.a']) ?></p>
    </details>

    <details class="w-[calc(100%-3rem)] max-w-3xl mx-auto mb-4 rounded-2xl bg-white text-[#0B3D5C] border border-[#0B3D5C]/10 shadow-sm p-6">
        <summary class="cursor-pointer font-medium text-lg marker:text-[#D9B45C]"><?= $e($t['faq.q10.q']) ?></summary>
        <!-- À compléter et à décider ensemble -->
        <p class="mt-3 leading-relaxed text-[#0B3D5C]/80"><?= $e($t['faq.q10.a']) ?></p>
    </details>


</div>