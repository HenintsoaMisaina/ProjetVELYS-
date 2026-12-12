<?php
// Variables reçues : $t (traductions), $lang ('fr' ou 'en')
$e = fn(string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="<?= $e($lang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $e($t['home.title']) ?></title>
    <meta name="description" content="<?= $e($t['home.meta_description']) ?>">

</head>
<body>

    <!-- header / navigation : à ajouter plus tard (layout commun) -->

    <!-- ========== HERO ========== -->
    <section class="bg-[#0B3D5C] text-[#FDF8EE] py-24 px-6 text-center">
        <div class="max-w-6xl mx-auto mb-12 aspect-[21/9] rounded-2xl bg-[#FDF8EE]/10 flex items-center justify-center" role="img" aria-label="<?= $e($t['home.hero.photo_alt']) ?>">[photo]</div>

        <p class="uppercase tracking-[0.2em] text-sm text-[#D9B45C] mb-4"><?= $e($t['home.hero.kicker']) ?></p>
        <h1 class="font-script text-4xl md:text-5xl text-[#D9B45C] mb-6 max-w-4xl mx-auto"><?= $e($t['home.hero.h1']) ?></h1>
        <p class="text-lg md:text-xl text-[#FDF8EE]/90 max-w-2xl mx-auto mb-8"><?= $e($t['home.hero.intro']) ?></p>

        <a href="#" class="m-2 inline-flex items-center gap-2 rounded-full bg-[#D9B45C] text-[#0B3D5C] px-8 py-3 font-medium hover:bg-[#D9B45C]/90 transition-colors"><?= $e($t['home.hero.btn_devis']) ?></a>
        <a href="#" class="m-2 inline-flex items-center gap-2 rounded-full border border-[#FDF8EE] px-8 py-3 font-medium hover:bg-[#FDF8EE] hover:text-[#0B3D5C] transition-colors"><?= $e($t['home.hero.btn_voyages']) ?></a>

        <!-- Bandeau de confiance -->
        <ul class="max-w-4xl mx-auto mt-12 grid gap-4 sm:grid-cols-3 text-sm text-[#FDF8EE]/90">
            <?php foreach ($t['home.trust'] as $item): ?>
                <li class="rounded-full border border-[#D9B45C]/40 px-4 py-3">[picto] <?= $e($item) ?></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <!-- ========== BLOC 1 : NOTRE PROMESSE ========== -->
    <section class="bg-[#FDF8EE] text-[#0B3D5C] py-20 px-6 text-center">
        <h2 class="font-script text-3xl md:text-4xl mb-8"><?= $e($t['home.promesse.h2']) ?></h2>
        <?php foreach ($t['home.promesse.paragraphs'] as $paragraphe): ?>
            <p class="max-w-2xl mx-auto mb-4 text-[#0B3D5C]/80 leading-relaxed"><?= $e($paragraphe) ?></p>
        <?php endforeach; ?>
        <a class="mt-4 inline-flex items-center justify-center gap-2 rounded-full border border-[#0B3D5C] px-6 py-3 text-sm font-medium text-[#0B3D5C] hover:bg-[#0B3D5C] hover:text-[#FDF8EE] transition-colors" href="#"><?= $e($t['home.promesse.link']) ?></a>
    </section>

    <!-- ========== BLOC 2 : CE QUE NOUS FAISONS ========== -->
    <section class="bg-white text-[#0B3D5C] py-20 px-6 text-center">
        <h2 class="font-script text-3xl md:text-4xl mb-8"><?= $e($t['home.services.h2']) ?></h2>
        <p class="max-w-2xl mx-auto mb-10 text-[#0B3D5C]/80 leading-relaxed"><?= $e($t['home.services.intro']) ?></p>
        <ul class="max-w-6xl mx-auto mb-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 text-left">
            <?php foreach ($t['home.services.items'] as $item): ?>
                <li class="bg-[#FDF8EE] rounded-2xl shadow-sm border border-[#0B3D5C]/10 p-6 text-[#0B3D5C]/80 leading-relaxed"><strong class="text-[#0B3D5C]"><?= $e($item['titre']) ?></strong> — <?= $e($item['desc']) ?></li>
            <?php endforeach; ?>
        </ul>
        <a class="inline-flex items-center justify-center gap-2 rounded-full border border-[#0B3D5C] px-6 py-3 text-sm font-medium text-[#0B3D5C] hover:bg-[#0B3D5C] hover:text-[#FDF8EE] transition-colors" href="#"><?= $e($t['home.services.link']) ?></a>
    </section>

    <!-- ========== BLOC 3 : DES VOYAGES À VOTRE IMAGE ========== -->
    <section class="bg-[#FDF8EE] text-[#0B3D5C] py-20 px-6 text-center">
        <h2 class="font-script text-3xl md:text-4xl mb-8"><?= $e($t['home.profils.h2']) ?></h2>
        <ul class="max-w-6xl mx-auto grid gap-10 md:grid-cols-2 text-left">
            <?php foreach ($t['home.profils.items'] as $profil): ?>
                <li class="bg-white rounded-2xl shadow-sm border border-[#0B3D5C]/10 overflow-hidden flex flex-col">
                    <div class="aspect-[16/9] bg-[#0B3D5C]/5 flex items-center justify-center">[photo]</div>
                    <h3 class="font-script text-2xl px-8 pt-8 mb-3"><?= $e($profil['titre']) ?></h3>
                    <p class="px-8 mb-5 text-[#0B3D5C]/80 leading-relaxed"><?= $e($profil['desc']) ?></p>
                    <a class="mt-auto mx-8 mb-8 inline-flex items-center justify-center gap-2 rounded-full border border-[#0B3D5C] px-6 py-3 text-sm font-medium text-[#0B3D5C] hover:bg-[#0B3D5C] hover:text-[#FDF8EE] transition-colors" href="#"><?= $e($profil['lien']) ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <!-- ========== BLOC 4 : NOTRE MÉTHODE ========== -->
    <section class="bg-white text-[#0B3D5C] py-20 px-6 text-center">
        <h2 class="font-script text-3xl md:text-4xl mb-8"><?= $e($t['home.methode.h2']) ?></h2>
        <p class="max-w-2xl mx-auto mb-10 text-[#0B3D5C]/80 leading-relaxed"><?= $e($t['home.methode.intro']) ?></p>
        <ol class="max-w-3xl mx-auto mb-10 space-y-4 text-left list-decimal list-inside marker:font-bold marker:text-[#D9B45C]">
            <?php foreach ($t['home.methode.items'] as $etape): ?>
                <li class="bg-[#FDF8EE] rounded-2xl shadow-sm border border-[#0B3D5C]/10 p-6 text-[#0B3D5C]/80 leading-relaxed"><strong class="text-[#0B3D5C]"><?= $e($etape['titre']) ?></strong> — <?= $e($etape['desc']) ?></li>
            <?php endforeach; ?>
        </ol>
        <a class="inline-flex items-center justify-center gap-2 rounded-full border border-[#0B3D5C] px-6 py-3 text-sm font-medium text-[#0B3D5C] hover:bg-[#0B3D5C] hover:text-[#FDF8EE] transition-colors" href="#"><?= $e($t['home.methode.link']) ?></a>
    </section>

    <!-- ========== BLOC 5 : POURQUOI VELYS ========== -->
    <section class="bg-[#FDF8EE] text-[#0B3D5C] py-20 px-6 text-center">
        <h2 class="font-script text-3xl md:text-4xl mb-8"><?= $e($t['home.pourquoi.h2']) ?></h2>
        <ul class="max-w-5xl mx-auto grid gap-6 md:grid-cols-2 text-left">
            <?php foreach ($t['home.pourquoi.items'] as $item): ?>
                <li class="bg-white rounded-2xl shadow-sm border border-[#0B3D5C]/10 p-6 text-[#0B3D5C]/80 leading-relaxed"><strong class="text-[#0B3D5C]"><?= $e($item['titre']) ?></strong> — <?= $e($item['desc']) ?></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <!-- ========== BLOC 6 : TÉMOIGNAGES ========== -->
    <section class="bg-white text-[#0B3D5C] py-20 px-6 text-center">
        <h2 class="font-script text-3xl md:text-4xl mb-8"><?= $e($t['home.temoignages.h2']) ?></h2>
        <ul class="max-w-6xl mx-auto grid gap-6 md:grid-cols-3">
            <li><blockquote class="h-full bg-[#FDF8EE] rounded-2xl shadow-sm border border-[#0B3D5C]/10 p-8 italic text-[#0B3D5C]/80">[Témoignage 1]</blockquote></li>
            <li><blockquote class="h-full bg-[#FDF8EE] rounded-2xl shadow-sm border border-[#0B3D5C]/10 p-8 italic text-[#0B3D5C]/80">[Témoignage 2]</blockquote></li>
            <li><blockquote class="h-full bg-[#FDF8EE] rounded-2xl shadow-sm border border-[#0B3D5C]/10 p-8 italic text-[#0B3D5C]/80">[Témoignage 3]</blockquote></li>
        </ul>
    </section>

    <!-- ========== BLOC 7 : APPEL FINAL ========== -->
    <section class="bg-[#0B3D5C] text-[#FDF8EE] py-16 px-6 text-center">
        <h2 class="font-script text-3xl text-[#D9B45C] mb-4"><?= $e($t['home.cta.h2']) ?></h2>
        <p class="max-w-2xl mx-auto mb-8 text-[#FDF8EE]/90"><?= $e($t['home.cta.intro']) ?></p>
        <a href="#" class="m-2 inline-flex items-center gap-2 rounded-full bg-[#D9B45C] text-[#0B3D5C] px-8 py-3 font-medium hover:bg-[#D9B45C]/90 transition-colors"><?= $e($t['home.cta.btn_devis']) ?></a>
        <a href="#" class="m-2 inline-flex items-center gap-2 rounded-full border border-[#FDF8EE] px-8 py-3 font-medium hover:bg-[#FDF8EE] hover:text-[#0B3D5C] transition-colors"><?= $e($t['home.cta.btn_whatsapp']) ?></a>
    </section>

    <!-- footer : à ajouter plus tard (layout commun) -->

</body>
</html>