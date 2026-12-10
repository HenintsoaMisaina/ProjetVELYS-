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

    <style>
        /* ===== CSS TEMPORAIRE : supprimer tout ce bloc pour repartir de zéro ===== */
        body { font-family: sans-serif; max-width: 960px; margin: auto; padding: 0 1rem; line-height: 1.5; }
        section { padding: 2rem 0; border-bottom: 1px solid #ccc; }
        .photo { background: #ddd; min-height: 120px; display: grid; place-items: center; }
        .hero .photo { min-height: 50vh; }
        .grille { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; list-style: none; padding: 0; }
        .btn { display: inline-block; border: 1px solid #333; padding: .5rem 1rem; margin: .25rem; text-decoration: none; color: inherit; }
        /* ===== FIN CSS TEMPORAIRE ===== */
    </style>
</head>
<body>

    <!-- header / navigation : à ajouter plus tard (layout commun) -->

    <!-- ========== HERO ========== -->
    <section class="hero">
        <div class="photo" role="img" aria-label="<?= $e($t['home.hero.photo_alt']) ?>">[photo]</div>

        <p><?= $e($t['home.hero.kicker']) ?></p>
        <h1><?= $e($t['home.hero.h1']) ?></h1>
        <p><?= $e($t['home.hero.intro']) ?></p>

        <a href="#" class="btn"><?= $e($t['home.hero.btn_devis']) ?></a>
        <a href="#" class="btn"><?= $e($t['home.hero.btn_voyages']) ?></a>

        <!-- Bandeau de confiance -->
        <ul class="grille">
            <?php foreach ($t['home.trust'] as $item): ?>
                <li>[picto] <?= $e($item) ?></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <!-- ========== BLOC 1 : NOTRE PROMESSE ========== -->
    <section>
        <h2><?= $e($t['home.promesse.h2']) ?></h2>
        <?php foreach ($t['home.promesse.paragraphs'] as $paragraphe): ?>
            <p><?= $e($paragraphe) ?></p>
        <?php endforeach; ?>
        <a href="#"><?= $e($t['home.promesse.link']) ?></a>
    </section>

    <!-- ========== BLOC 2 : CE QUE NOUS FAISONS ========== -->
    <section>
        <h2><?= $e($t['home.services.h2']) ?></h2>
        <p><?= $e($t['home.services.intro']) ?></p>
        <ul>
            <?php foreach ($t['home.services.items'] as $item): ?>
                <li><strong><?= $e($item['titre']) ?></strong> — <?= $e($item['desc']) ?></li>
            <?php endforeach; ?>
        </ul>
        <a href="#"><?= $e($t['home.services.link']) ?></a>
    </section>

    <!-- ========== BLOC 3 : DES VOYAGES À VOTRE IMAGE ========== -->
    <section>
        <h2><?= $e($t['home.profils.h2']) ?></h2>
        <ul class="grille">
            <?php foreach ($t['home.profils.items'] as $profil): ?>
                <li>
                    <div class="photo">[photo]</div>
                    <h3><?= $e($profil['titre']) ?></h3>
                    <p><?= $e($profil['desc']) ?></p>
                    <a href="#"><?= $e($profil['lien']) ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <!-- ========== BLOC 4 : NOTRE MÉTHODE ========== -->
    <section>
        <h2><?= $e($t['home.methode.h2']) ?></h2>
        <p><?= $e($t['home.methode.intro']) ?></p>
        <ol>
            <?php foreach ($t['home.methode.items'] as $etape): ?>
                <li><strong><?= $e($etape['titre']) ?></strong> — <?= $e($etape['desc']) ?></li>
            <?php endforeach; ?>
        </ol>
        <a href="#"><?= $e($t['home.methode.link']) ?></a>
    </section>

    <!-- ========== BLOC 5 : POURQUOI VELYS ========== -->
    <section>
        <h2><?= $e($t['home.pourquoi.h2']) ?></h2>
        <ul>
            <?php foreach ($t['home.pourquoi.items'] as $item): ?>
                <li><strong><?= $e($item['titre']) ?></strong> — <?= $e($item['desc']) ?></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <!-- ========== BLOC 6 : TÉMOIGNAGES ========== -->
    <section>
        <h2><?= $e($t['home.temoignages.h2']) ?></h2>
        <ul class="grille">
            <li><blockquote>[Témoignage 1]</blockquote></li>
            <li><blockquote>[Témoignage 2]</blockquote></li>
            <li><blockquote>[Témoignage 3]</blockquote></li>
        </ul>
    </section>

    <!-- ========== BLOC 7 : APPEL FINAL ========== -->
    <section>
        <h2><?= $e($t['home.cta.h2']) ?></h2>
        <p><?= $e($t['home.cta.intro']) ?></p>
        <a href="#" class="btn"><?= $e($t['home.cta.btn_devis']) ?></a>
        <a href="#" class="btn"><?= $e($t['home.cta.btn_whatsapp']) ?></a>
    </section>

    <!-- footer : à ajouter plus tard (layout commun) -->

</body>
</html>