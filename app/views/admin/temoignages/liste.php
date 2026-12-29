<?php
$e = fn($v) => htmlspecialchars((string) $v);
$csrf = '<input type="hidden" name="csrf_token" value="' . $e($_SESSION['csrf_token'] ?? '') . '">';
require __DIR__ . '/../partials/entete.php';
?>
<h1 class="text-2xl font-bold my-4">Témoignages</h1>
<?php if ($message): ?>
    <p class="mb-4 font-medium"><?= $e($message) ?></p><?php endif ?>
<a href="/admin/temoignages/ajouter" class="rounded-full bg-[#D9B45C] px-6 py-2 font-medium">Ajouter</a>

<?php if (!$temoignages): ?>
    <p class="mt-6">Aucun témoignage.</p><?php endif ?>
<?php foreach ($temoignages as $t):
    $id = (int) $t['id']; ?>
    <article class="mt-6 rounded-2xl bg-white p-6 shadow-sm">
        <p class="font-bold"><?= $e($t['prenom']) ?> · <?= $t['visible'] ? 'Publié' : 'Masqué' ?></p>
        <p class="my-3"><?= nl2br($e($t['texte'])) ?></p>
        <?php if (!$t['accord_client']): ?>
            <p class="mb-3 text-sm">Accord du client manquant</p><?php endif ?>
        <div class="flex flex-wrap gap-4">
            <a href="/admin/temoignages/modifier/<?= $id ?>" class="underline">Modifier</a>
            <?php if ($t['visible'] || $t['accord_client']):
                $a = $t['visible'] ? 'depublier' : 'publier'; ?>
                <form method="POST" action="/admin/temoignages/<?= $a ?>/<?= $id ?>"><?= $csrf ?>
                    <button class="underline cursor-pointer"><?= $t['visible'] ? 'Dépublier' : 'Publier' ?></button>
                </form>
            <?php endif ?>
            <details>
                <summary class="cursor-pointer">Supprimer</summary>
                <form method="POST" action="/admin/temoignages/supprimer/<?= $id ?>"><?= $csrf ?>
                    <button class="underline cursor-pointer">Confirmer la suppression</button>
                </form>
            </details>
        </div>
    </article>
<?php endforeach ?>
</main>
</body>

</html>