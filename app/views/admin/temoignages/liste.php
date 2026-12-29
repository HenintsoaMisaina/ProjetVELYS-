<?php
$e = fn($v) => htmlspecialchars((string) $v);
$csrf = '<input type="hidden" name="csrf_token" value="' . $e($_SESSION['csrf_token'] ?? '') . '">';
require __DIR__ . '/../partials/entete.php';
?>
<div class="bar">
    <h1>Témoignages</h1>
    <a href="/admin/temoignages/ajouter" class="btn">Ajouter un témoignage</a>
</div>
<?php if ($message): ?>
    <p class="info" role="status"><?= $e($message) ?></p>
<?php endif ?>
<?php if (!$temoignages): ?>
    <p>Aucun témoignage.</p>
<?php endif ?>
<div class="cards">
    <?php foreach ($temoignages as $t):
        $id = (int) $t['id']; ?>
        <article class="card">
            <header>
                <h2><?= $e($t['prenom']) ?></h2>
                <span class="badge <?= $t['visible'] ? 'on' : '' ?>"><?= $t['visible'] ? 'Publié' : 'Masqué' ?></span>
            </header>
            <p><?= nl2br($e($t['texte'])) ?></p>
            <?php if (!$t['accord_client']): ?>
                <p class="warn">Accord du client manquant</p>
            <?php endif ?>
            <div class="actions">
                <a href="/admin/temoignages/modifier/<?= $id ?>">Modifier</a>
                <?php if ($t['visible'] || $t['accord_client']):
                    $a = $t['visible'] ? 'depublier' : 'publier'; ?>
                    <form method="POST" action="/admin/temoignages/<?= $a ?>/<?= $id ?>"><?= $csrf ?>
                        <button class="link"><?= $t['visible'] ? 'Dépublier' : 'Publier' ?></button>
                    </form>
                <?php endif ?>
                <details>
                    <summary>Supprimer</summary>
                    <form method="POST" action="/admin/temoignages/supprimer/<?= $id ?>"><?= $csrf ?>
                        <button class="link">Confirmer la suppression</button>
                    </form>
                </details>
            </div>
        </article>
    <?php endforeach ?>
</div>
</main>
</div>
</body>

</html>