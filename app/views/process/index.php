<?php
// Variables reçues : $t (traductions), $lang ('fr' ou 'en')
$e = fn(string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="<?= $e($lang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $e($t['process.title']) ?></title>

    <style>
        /* ===== CSS TEMPORAIRE : supprimer tout ce bloc pour repartir de zéro ===== */
        body { font-family: sans-serif; max-width: 960px; margin: auto; padding: 0 1rem; line-height: 1.5; }
        section { padding: 2rem 0; border-bottom: 1px solid #ccc; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: .5rem; text-align: left; vertical-align: top; }
        .btn { display: inline-block; border: 1px solid #333; padding: .5rem 1rem; margin: .25rem; text-decoration: none; color: inherit; }
        /* ===== FIN CSS TEMPORAIRE ===== */
    </style>
</head>
<body>

    <!-- header / navigation : à ajouter plus tard (layout commun) -->

    <!-- ========== EN-TÊTE DE PAGE ========== -->
    <section>
        <h1><?= $e($t['process.h1']) ?></h1>
        <p><?= $e($t['process.intro1']) ?></p>
        <p><?= $e($t['process.intro2']) ?></p>
    </section>

    <!-- ========== ÉTAPE 01 ========== -->
    <section>
        <h2><?= $e($t['process.s1.title']) ?></h2>
        <p><?= $e($t['process.s1.text']) ?></p>
    </section>

    <!-- ========== ÉTAPE 02 ========== -->
    <section>
        <h2><?= $e($t['process.s2.title']) ?></h2>
        <p><?= $e($t['process.s2.text']) ?></p>
    </section>

    <!-- ========== ÉTAPE 03 ========== -->
    <section>
        <h2><?= $e($t['process.s3.title']) ?></h2>
        <p><?= $e($t['process.s3.intro']) ?></p>
        <ul>
            <?php foreach ($t['process.s3.list'] as $item): ?>
                <li><?= $e($item) ?></li>
            <?php endforeach; ?>
        </ul>
        <p><?= $e($t['process.s3.outro']) ?></p>
    </section>

    <!-- ========== ÉTAPE 04 ========== -->
    <section>
        <h2><?= $e($t['process.s4.title']) ?></h2>
        <p><?= $e($t['process.s4.text']) ?></p>
    </section>

    <!-- ========== COMPARATIF DES FORMULES ========== -->
    <section>
        <p><?= $e($t['process.cmp.kicker']) ?></p>
        <h2><?= $e($t['process.cmp.h2']) ?></h2>
        <p><?= $e($t['process.cmp.intro']) ?></p>

        <table>
            <thead>
                <tr>
                    <td></td>
                    <th scope="col"><?= $e($t['process.cmp.col_a']) ?></th>
                    <th scope="col"><?= $e($t['process.cmp.col_b']) ?></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th scope="row"><?= $e($t['process.cmp.r1.label']) ?></th>
                    <td><?= $e($t['process.cmp.r1.a']) ?></td>
                    <td><?= $e($t['process.cmp.r1.b']) ?></td>
                </tr>
                <tr>
                    <th scope="row"><?= $e($t['process.cmp.r2.label']) ?></th>
                    <td><?= $e($t['process.cmp.r2.a']) ?></td>
                    <td><?= $e($t['process.cmp.r2.b']) ?></td>
                </tr>
                <tr>
                    <th scope="row"><?= $e($t['process.cmp.r3.label']) ?></th>
                    <td><?= $e($t['process.cmp.r3.a']) ?></td>
                    <td><?= $e($t['process.cmp.r3.b']) ?></td>
                </tr>
                <tr>
                    <th scope="row"><?= $e($t['process.cmp.r4.label']) ?></th>
                    <td><?= $e($t['process.cmp.r4.a']) ?></td>
                    <td><?= $e($t['process.cmp.r4.b']) ?></td>
                </tr>
                <tr>
                    <th scope="row"><?= $e($t['process.cmp.r5.label']) ?></th>
                    <td><?= $e($t['process.cmp.r5.a']) ?></td>
                    <td><?= $e($t['process.cmp.r5.b']) ?></td>
                </tr>
            </tbody>
        </table>

        <p><a href="#" class="btn"><?= $e($t['process.cmp.btn']) ?></a></p>
    </section>

    <!-- footer : à ajouter plus tard (layout commun) -->

</body>
</html>