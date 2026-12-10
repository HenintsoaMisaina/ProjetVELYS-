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

    <style>
        /* ===== CSS TEMPORAIRE : supprimer tout ce bloc pour repartir de zéro ===== */
        body { font-family: sans-serif; max-width: 960px; margin: auto; padding: 0 1rem; line-height: 1.5; }
        details { border-bottom: 1px solid #ccc; padding: .75rem 0; }
        summary { cursor: pointer; font-weight: bold; }
        /* ===== FIN CSS TEMPORAIRE ===== */
    </style>
</head>
<body>

    <!-- header / navigation : à ajouter plus tard (layout commun) -->

    <!-- NOTE AGENCE : les réponses entre crochets [ ] sont à confirmer par l'agence avant publication -->

    <h1><?= $e($t['faq.h1']) ?></h1>

    <!-- Astuce : ajouter l'attribut "open" sur un <details> pour l'afficher déplié -->

    <details>
        <summary><?= $e($t['faq.q1.q']) ?></summary>
        <p><?= $e($t['faq.q1.a']) ?></p>
    </details>

    <details>
        <summary><?= $e($t['faq.q2.q']) ?></summary>
        <p><?= $e($t['faq.q2.a']) ?></p>
    </details>

    <details>
        <summary><?= $e($t['faq.q3.q']) ?></summary>
        <p><?= $e($t['faq.q3.a']) ?></p>
    </details>

    <details>
        <summary><?= $e($t['faq.q4.q']) ?></summary>
        <p><?= $e($t['faq.q4.a']) ?></p>
    </details>

    <details>
        <summary><?= $e($t['faq.q5.q']) ?></summary>
        <p><?= $e($t['faq.q5.a']) ?></p>
    </details>

    <details>
        <summary><?= $e($t['faq.q6.q']) ?></summary>
        <p><?= $e($t['faq.q6.a']) ?> <a href="#"><?= $e($t['faq.q6.link']) ?></a></p>
    </details>

    <details>
        <summary><?= $e($t['faq.q7.q']) ?></summary>
        <!-- À compléter et à décider ensemble -->
        <p><?= $e($t['faq.q7.a']) ?></p>
    </details>

    <details>
        <summary><?= $e($t['faq.q8.q']) ?></summary>
        <p><?= $e($t['faq.q8.a']) ?></p>
    </details>

    <details>
        <summary><?= $e($t['faq.q9.q']) ?></summary>
        <!-- À compléter et à décider ensemble -->
        <p><?= $e($t['faq.q9.a']) ?></p>
    </details>

    <details>
        <summary><?= $e($t['faq.q10.q']) ?></summary>
        <!-- À compléter et à décider ensemble -->
        <p><?= $e($t['faq.q10.a']) ?></p>
    </details>

    <!-- footer : à ajouter plus tard (layout commun) -->

</body>
</html>