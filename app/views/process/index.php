<?php
// Variables reçues : $t (traductions), $lang ('fr' ou 'en')
$e = fn(string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
?>
<div class="bg-[#FDF8EE] text-[#0B3D5C]">

    <!-- header / navigation : à ajouter plus tard (layout commun) -->

    <!-- ========== EN-TÊTE DE PAGE ========== -->
    <section class="relative overflow-hidden bg-[#0B3D5C] text-[#FDF8EE] py-24 px-6 text-center mb-16">
        <svg class="absolute inset-x-0 bottom-0 w-full h-10 text-[#FDF8EE]" viewBox="0 0 1200 40" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 20 Q 30 0 60 20 T 120 20 T 180 20 T 240 20 T 300 20 T 360 20 T 420 20 T 480 20 T 540 20 T 600 20 T 660 20 T 720 20 T 780 20 T 840 20 T 900 20 T 960 20 T 1020 20 T 1080 20 T 1140 20 T 1200 20 V40 H0 Z"
                fill="currentColor" fill-opacity="0.08" />
        </svg>
        <h1 class="font-script text-4xl md:text-5xl text-[#D9B45C] mb-6"><?= $e($t['process.h1']) ?></h1>
        <p class="text-lg md:text-xl text-[#FDF8EE]/90 max-w-2xl mx-auto mb-4"><?= $e($t['process.intro1']) ?></p>
        <p class="text-lg md:text-xl text-[#FDF8EE]/90 max-w-2xl mx-auto mb-4"><?= $e($t['process.intro2']) ?></p>
    </section>

    <!-- ========== ÉTAPE 01 ========== -->
    <section class="w-[calc(100%-3rem)] max-w-3xl mx-auto mb-6 rounded-2xl bg-white border border-[#0B3D5C]/10 shadow-sm p-8">
        <h2 class="font-script text-2xl text-[#0B3D5C] mb-3"><?= $e($t['process.s1.title']) ?></h2>
        <p class="leading-relaxed text-[#0B3D5C]/80"><?= $e($t['process.s1.text']) ?></p>
    </section>

    <!-- ========== ÉTAPE 02 ========== -->
    <section class="w-[calc(100%-3rem)] max-w-3xl mx-auto mb-6 rounded-2xl bg-white border border-[#0B3D5C]/10 shadow-sm p-8">
        <h2 class="font-script text-2xl text-[#0B3D5C] mb-3"><?= $e($t['process.s2.title']) ?></h2>
        <p class="leading-relaxed text-[#0B3D5C]/80"><?= $e($t['process.s2.text']) ?></p>
    </section>

    <!-- ========== ÉTAPE 03 ========== -->
    <section class="w-[calc(100%-3rem)] max-w-3xl mx-auto mb-6 rounded-2xl bg-white border border-[#0B3D5C]/10 shadow-sm p-8">
        <h2 class="font-script text-2xl text-[#0B3D5C] mb-3"><?= $e($t['process.s3.title']) ?></h2>
        <p class="leading-relaxed text-[#0B3D5C]/80"><?= $e($t['process.s3.intro']) ?></p>
        <ul class="my-4 space-y-2 list-disc list-inside marker:text-[#D9B45C]">
            <?php foreach ($t['process.s3.list'] as $item): ?>
                <li class="text-[#0B3D5C]/80"><?= $e($item) ?></li>
            <?php endforeach; ?>
        </ul>
        <p class="leading-relaxed text-[#0B3D5C]/80"><?= $e($t['process.s3.outro']) ?></p>
    </section>

    <!-- ========== ÉTAPE 04 ========== -->
    <section class="w-[calc(100%-3rem)] max-w-3xl mx-auto mb-6 rounded-2xl bg-white border border-[#0B3D5C]/10 shadow-sm p-8">
        <h2 class="font-script text-2xl text-[#0B3D5C] mb-3"><?= $e($t['process.s4.title']) ?></h2>
        <p class="leading-relaxed text-[#0B3D5C]/80"><?= $e($t['process.s4.text']) ?></p>
    </section>

    <!-- ========== COMPARATIF DES FORMULES ========== -->
    <section class="mt-16 bg-white py-20 px-4 md:px-6 text-center">
        <p class="uppercase tracking-[0.2em] text-sm text-[#0B3D5C]/70 mb-4"><?= $e($t['process.cmp.kicker']) ?></p>
        <h2 class="font-script text-3xl md:text-4xl mb-6"><?= $e($t['process.cmp.h2']) ?></h2>
        <p class="max-w-2xl mx-auto mb-10 leading-relaxed text-[#0B3D5C]/80"><?= $e($t['process.cmp.intro']) ?></p>

        <table class="w-full max-w-4xl mx-auto table-fixed border-collapse break-words text-left text-xs sm:text-sm md:text-base">
            <thead>
                <tr class="border-b border-[#0B3D5C]/10">
                    <td></td>
                    <th class="bg-[#0B3D5C] text-[#FDF8EE] font-medium align-top p-2 md:p-4" scope="col"><?= $e($t['process.cmp.col_a']) ?></th>
                    <th class="bg-[#0B3D5C] text-[#FDF8EE] font-medium align-top p-2 md:p-4" scope="col"><?= $e($t['process.cmp.col_b']) ?></th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b border-[#0B3D5C]/10">
                    <th class="bg-[#FDF8EE] text-[#0B3D5C] font-medium align-top p-2 md:p-4" scope="row"><?= $e($t['process.cmp.r1.label']) ?></th>
                    <td class="align-top p-2 md:p-4 text-[#0B3D5C]/80"><?= $e($t['process.cmp.r1.a']) ?></td>
                    <td class="align-top p-2 md:p-4 text-[#0B3D5C]/80"><?= $e($t['process.cmp.r1.b']) ?></td>
                </tr>
                <tr class="border-b border-[#0B3D5C]/10">
                    <th class="bg-[#FDF8EE] text-[#0B3D5C] font-medium align-top p-2 md:p-4" scope="row"><?= $e($t['process.cmp.r2.label']) ?></th>
                    <td class="align-top p-2 md:p-4 text-[#0B3D5C]/80"><?= $e($t['process.cmp.r2.a']) ?></td>
                    <td class="align-top p-2 md:p-4 text-[#0B3D5C]/80"><?= $e($t['process.cmp.r2.b']) ?></td>
                </tr>
                <tr class="border-b border-[#0B3D5C]/10">
                    <th class="bg-[#FDF8EE] text-[#0B3D5C] font-medium align-top p-2 md:p-4" scope="row"><?= $e($t['process.cmp.r3.label']) ?></th>
                    <td class="align-top p-2 md:p-4 text-[#0B3D5C]/80"><?= $e($t['process.cmp.r3.a']) ?></td>
                    <td class="align-top p-2 md:p-4 text-[#0B3D5C]/80"><?= $e($t['process.cmp.r3.b']) ?></td>
                </tr>
                <tr class="border-b border-[#0B3D5C]/10">
                    <th class="bg-[#FDF8EE] text-[#0B3D5C] font-medium align-top p-2 md:p-4" scope="row"><?= $e($t['process.cmp.r4.label']) ?></th>
                    <td class="align-top p-2 md:p-4 text-[#0B3D5C]/80"><?= $e($t['process.cmp.r4.a']) ?></td>
                    <td class="align-top p-2 md:p-4 text-[#0B3D5C]/80"><?= $e($t['process.cmp.r4.b']) ?></td>
                </tr>
                <tr class="border-b border-[#0B3D5C]/10">
                    <th class="bg-[#FDF8EE] text-[#0B3D5C] font-medium align-top p-2 md:p-4" scope="row"><?= $e($t['process.cmp.r5.label']) ?></th>
                    <td class="align-top p-2 md:p-4 text-[#0B3D5C]/80"><?= $e($t['process.cmp.r5.a']) ?></td>
                    <td class="align-top p-2 md:p-4 text-[#0B3D5C]/80"><?= $e($t['process.cmp.r5.b']) ?></td>
                </tr>
            </tbody>
        </table>

        <p class="mt-10"><a href="<?= $e($url['travels']) ?>" class="inline-flex items-center gap-2 rounded-full bg-[#D9B45C] text-[#0B3D5C] px-8 py-3 font-medium hover:bg-[#D9B45C]/90 transition-colors"><?= $e($t['process.cmp.btn']) ?></a></p>
    </section>

    <!-- footer : à ajouter plus tard (layout commun) -->

</div>