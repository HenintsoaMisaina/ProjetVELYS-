<?php
// Variables reçues : $t (traductions), $lang ('fr' ou 'en')
$e = fn(string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="<?= $e($lang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $e($t['faq.title']) ?></title>
</head>
<body class="bg-[#FDF8EE] text-[#0B3D5C] pb-20">

    <!-- header / navigation : à ajouter plus tard (layout commun) -->

    <!-- NOTE AGENCE : les réponses entre crochets [ ] sont à confirmer par l'agence avant publication -->

    <h1 class="bg-[#0B3D5C] text-[#D9B45C] font-script text-4xl md:text-5xl text-center py-24 px-6 mb-16"><?= $e($t['faq.h1']) ?></h1>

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
        <p class="mt-3 leading-relaxed text-[#0B3D5C]/80"><?= $e($t['faq.q6.a']) ?> <a href="#" class="font-medium underline text-[#0B3D5C] hover:text-[#D9B45C] transition-colors"><?= $e($t['faq.q6.link']) ?></a></p>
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

    <!-- footer : à ajouter plus tard (layout commun) -->

</body>
</html>