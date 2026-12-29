<?php
$e = fn($v) => htmlspecialchars((string) $v);
$champ = 'mt-1 mb-4 w-full rounded-lg border border-[#0B3D5C]/30 bg-white p-2';
require __DIR__ . '/../partials/entete.php';
?>
<h1 class="text-2xl font-bold my-4">Témoignage</h1>
<?php if ($erreur): ?>
    <p class="mb-4 font-medium"><?= $e($erreur) ?></p><?php endif ?>
<form method="POST" action="<?= $e($action) ?>">
    <input type="hidden" name="csrf_token" value="<?= $e($_SESSION['csrf_token'] ?? '') ?>">
    <label>Prénom <input name="prenom" required class="<?= $champ ?>"
            value="<?= $e($temoignage['prenom'] ?? '') ?>"></label>
    <label>Type de voyage <input name="type_voyage" class="<?= $champ ?>"
            value="<?= $e($temoignage['type_voyage'] ?? '') ?>"></label>
    <label>Texte (français) <textarea name="texte" rows="5" required
            class="<?= $champ ?>"><?= $e($temoignage['texte'] ?? '') ?></textarea></label>
    <label>Texte (anglais) <textarea name="texte_en" rows="5"
            class="<?= $champ ?>"><?= $e($temoignage['texte_en'] ?? '') ?></textarea></label>
    <label class="block mb-4"><input type="checkbox" name="accord_client" value="1"
            <?= !empty($temoignage['accord_client']) ? 'checked' : '' ?>> Le client autorise la publication</label>
    <button class="rounded-full bg-[#D9B45C] px-6 py-2 font-medium cursor-pointer">Enregistrer</button>
    <a href="/admin/temoignages" class="ml-4 underline">Annuler</a>
</form>
</main>
</body>

</html>