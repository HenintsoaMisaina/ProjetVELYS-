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

    <style>
        /* ===== CSS TEMPORAIRE : supprimer tout ce bloc pour repartir de zéro ===== */
        body { font-family: sans-serif; max-width: 960px; margin: auto; padding: 0 1rem; line-height: 1.5; }
        section { padding: 2rem 0; border-bottom: 1px solid #ccc; }
        .btn { display: inline-block; border: 1px solid #333; padding: .5rem 1rem; margin: .25rem; text-decoration: none; color: inherit; }
        /* ===== FIN CSS TEMPORAIRE ===== */
    </style>
</head>
<body>

    <!-- header / navigation : à ajouter plus tard (layout commun) -->

    <!-- ========== EN-TÊTE DE PAGE ========== -->
    <section>
        <h1><?= $e($t['services.h1']) ?></h1>
        <p><?= $e($t['services.intro']) ?></p>
    </section>

    <!-- ========== SERVICE 1 ========== -->
    <section>
        <h2><?= $e($items[0]['title']) ?></h2>
        <p><em><?= $e($items[0]['tagline']) ?></em></p>
        <p><?= $e($items[0]['text']) ?></p>
        <p><strong><?= $e($t['services.ideal_label']) ?></strong> <?= $e($items[0]['ideal']) ?></p>
    </section>

    <!-- ========== SERVICE 2 ========== -->
    <section>
        <h2><?= $e($items[1]['title']) ?></h2>
        <p><em><?= $e($items[1]['tagline']) ?></em></p>
        <p><?= $e($items[1]['text']) ?></p>
        <p><strong><?= $e($t['services.ideal_label']) ?></strong> <?= $e($items[1]['ideal']) ?></p>
    </section>

    <!-- ========== SERVICE 3 ========== -->
    <section>
        <h2><?= $e($items[2]['title']) ?></h2>
        <p><em><?= $e($items[2]['tagline']) ?></em></p>
        <p><?= $e($items[2]['text']) ?></p>
    </section>

    <!-- ========== SERVICE 4 ========== -->
    <section>
        <h2><?= $e($items[3]['title']) ?></h2>
        <p><em><?= $e($items[3]['tagline']) ?></em></p>
        <p><?= $e($items[3]['text']) ?></p>
    </section>

    <!-- ========== SERVICE 5 ========== -->
    <section>
        <h2><?= $e($items[4]['title']) ?></h2>
        <p><em><?= $e($items[4]['tagline']) ?></em></p>
        <p><?= $e($items[4]['text']) ?></p>
    </section>

    <!-- ========== SERVICE 6 ========== -->
    <section>
        <h2><?= $e($items[5]['title']) ?></h2>
        <p><em><?= $e($items[5]['tagline']) ?></em></p>
        <p><?= $e($items[5]['text']) ?></p>
    </section>

    <!-- ========== SERVICE 7 ========== -->
    <section>
        <h2><?= $e($items[6]['title']) ?></h2>
        <p><em><?= $e($items[6]['tagline']) ?></em></p>
        <p><?= $e($items[6]['text']) ?></p>
    </section>

    <!-- ========== APPEL À L'ACTION ========== -->
    <section>
        <h2><?= $e($t['services.cta.h2']) ?></h2>
        <p><?= $e($t['services.cta.p']) ?></p>
        <a href="#" class="btn"><?= $e($t['services.cta.btn']) ?></a>
    </section>

    <!-- footer : à ajouter plus tard (layout commun) -->

</body>
</html>