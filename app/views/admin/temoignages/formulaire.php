<?php
$e = fn($v) => htmlspecialchars((string) $v);
require __DIR__ . '/../partials/entete.php';
?>
<div class="bar">
        <h1>Témoignage</h1>
</div>
<?php if ($erreur): ?>
        <p class="error" role="alert"><?= $e($erreur) ?></p>
<?php endif ?>
<form method="POST" action="<?= $e($action) ?>" class="panel">
        <input type="hidden" name="csrf_token" value="<?= $e($_SESSION['csrf_token'] ?? '') ?>">
        <div class="two">
                <label>Prénom <input name="prenom" required value="<?= $e($temoignage['prenom'] ?? '') ?>"></label>
                <label>Type de voyage <input name="type_voyage"
                                value="<?= $e($temoignage['type_voyage'] ?? '') ?>"></label>
        </div>
        <label>Texte (français) <textarea name="texte" rows="5"
                        required><?= $e($temoignage['texte'] ?? '') ?></textarea></label>
        <label>Texte (anglais) <textarea name="texte_en"
                        rows="5"><?= $e($temoignage['texte_en'] ?? '') ?></textarea></label>
        <label class="check"><input type="checkbox" name="accord_client" value="1"
                        <?= !empty($temoignage['accord_client']) ? 'checked' : '' ?>> Le client autorise la
                publication</label>
        <div class="actions">
                <button class="btn">Enregistrer</button>
                <a href="/admin/temoignages">Annuler</a>
        </div>
</form>
</main>
</div>
</body>

</html>