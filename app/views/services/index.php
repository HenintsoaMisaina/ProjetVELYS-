<?php
// Variables reçues : $t (traductions), $lang ('fr' ou 'en')
$e = fn(string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
$items = $t['services.items'];
?>
<!DOCTYPE html>
<html lang="<?= $e($lang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $e($t['services.title']) ?></title>
</head>
<body class="bg-[#FDF8EE] text-[#0B3D5C]">

    <!-- header / navigation : à ajouter plus tard (layout commun) -->

    <!-- ========== EN-TÊTE DE PAGE ========== -->
    <section class="bg-[#0B3D5C] text-[#FDF8EE] py-24 px-6 text-center mb-16">
        <h1 class="font-script text-4xl md:text-5xl text-[#D9B45C] mb-6"><?= $e($t['services.h1']) ?></h1>
        <p class="text-lg md:text-xl text-[#FDF8EE]/90 max-w-2xl mx-auto"><?= $e($t['services.intro']) ?></p>
    </section>

    <!-- ========== SERVICE 1 ========== -->
    <section class="w-[calc(100%-3rem)] max-w-3xl mx-auto mb-6 rounded-2xl bg-white border border-[#0B3D5C]/10 shadow-sm p-8">
        <h2 class="font-script text-2xl text-[#0B3D5C] mb-3"><?= $e($items[0]['title']) ?></h2>
        <p class="font-medium text-[#0B3D5C] mb-3"><em><?= $e($items[0]['tagline']) ?></em></p>
        <p class="leading-relaxed text-[#0B3D5C]/80"><?= $e($items[0]['text']) ?></p>
        <p class="mt-5 pt-4 border-t border-[#D9B45C]/50 text-sm text-[#0B3D5C]/80"><strong class="text-[#0B3D5C]"><?= $e($t['services.ideal_label']) ?></strong> <?= $e($items[0]['ideal']) ?></p>
    </section>

    <!-- ========== SERVICE 2 ========== -->
    <section class="w-[calc(100%-3rem)] max-w-3xl mx-auto mb-6 rounded-2xl bg-white border border-[#0B3D5C]/10 shadow-sm p-8">
        <h2 class="font-script text-2xl text-[#0B3D5C] mb-3"><?= $e($items[1]['title']) ?></h2>
        <p class="font-medium text-[#0B3D5C] mb-3"><em><?= $e($items[1]['tagline']) ?></em></p>
        <p class="leading-relaxed text-[#0B3D5C]/80"><?= $e($items[1]['text']) ?></p>
        <p class="mt-5 pt-4 border-t border-[#D9B45C]/50 text-sm text-[#0B3D5C]/80"><strong class="text-[#0B3D5C]"><?= $e($t['services.ideal_label']) ?></strong> <?= $e($items[1]['ideal']) ?></p>
    </section>

    <!-- ========== SERVICE 3 ========== -->
    <section class="w-[calc(100%-3rem)] max-w-3xl mx-auto mb-6 rounded-2xl bg-white border border-[#0B3D5C]/10 shadow-sm p-8">
        <h2 class="font-script text-2xl text-[#0B3D5C] mb-3"><?= $e($items[2]['title']) ?></h2>
        <p class="font-medium text-[#0B3D5C] mb-3"><em><?= $e($items[2]['tagline']) ?></em></p>
        <p class="leading-relaxed text-[#0B3D5C]/80"><?= $e($items[2]['text']) ?></p>
    </section>

    <!-- ========== SERVICE 4 ========== -->
    <section class="w-[calc(100%-3rem)] max-w-3xl mx-auto mb-6 rounded-2xl bg-white border border-[#0B3D5C]/10 shadow-sm p-8">
        <h2 class="font-script text-2xl text-[#0B3D5C] mb-3"><?= $e($items[3]['title']) ?></h2>
        <p class="font-medium text-[#0B3D5C] mb-3"><em><?= $e($items[3]['tagline']) ?></em></p>
        <p class="leading-relaxed text-[#0B3D5C]/80"><?= $e($items[3]['text']) ?></p>
    </section>

    <!-- ========== SERVICE 5 ========== -->
    <section class="w-[calc(100%-3rem)] max-w-3xl mx-auto mb-6 rounded-2xl bg-white border border-[#0B3D5C]/10 shadow-sm p-8">
        <h2 class="font-script text-2xl text-[#0B3D5C] mb-3"><?= $e($items[4]['title']) ?></h2>
        <p class="font-medium text-[#0B3D5C] mb-3"><em><?= $e($items[4]['tagline']) ?></em></p>
        <p class="leading-relaxed text-[#0B3D5C]/80"><?= $e($items[4]['text']) ?></p>
    </section>

    <!-- ========== SERVICE 6 ========== -->
    <section class="w-[calc(100%-3rem)] max-w-3xl mx-auto mb-6 rounded-2xl bg-white border border-[#0B3D5C]/10 shadow-sm p-8">
        <h2 class="font-script text-2xl text-[#0B3D5C] mb-3"><?= $e($items[5]['title']) ?></h2>
        <p class="font-medium text-[#0B3D5C] mb-3"><em><?= $e($items[5]['tagline']) ?></em></p>
        <p class="leading-relaxed text-[#0B3D5C]/80"><?= $e($items[5]['text']) ?></p>
    </section>

    <!-- ========== SERVICE 7 ========== -->
    <section class="w-[calc(100%-3rem)] max-w-3xl mx-auto mb-6 rounded-2xl bg-white border border-[#0B3D5C]/10 shadow-sm p-8">
        <h2 class="font-script text-2xl text-[#0B3D5C] mb-3"><?= $e($items[6]['title']) ?></h2>
        <p class="font-medium text-[#0B3D5C] mb-3"><em><?= $e($items[6]['tagline']) ?></em></p>
        <p class="leading-relaxed text-[#0B3D5C]/80"><?= $e($items[6]['text']) ?></p>
    </section>

    <!-- ========== APPEL À L'ACTION ========== -->
    <section class="mt-16 bg-[#0B3D5C] text-[#FDF8EE] py-16 px-6 text-center">
        <h2 class="font-script text-3xl text-[#D9B45C] mb-4"><?= $e($t['services.cta.h2']) ?></h2>
        <p class="max-w-2xl mx-auto mb-8 text-[#FDF8EE]/90"><?= $e($t['services.cta.p']) ?></p>
        <a href="#" class="inline-flex items-center gap-2 rounded-full bg-[#D9B45C] text-[#0B3D5C] px-8 py-3 font-medium hover:bg-[#D9B45C]/90 transition-colors"><?= $e($t['services.cta.btn']) ?></a>
    </section>

    <!-- footer : à ajouter plus tard (layout commun) -->

</body>
</html>