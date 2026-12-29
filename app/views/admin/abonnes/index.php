<?php
$e = fn($v) => htmlspecialchars((string) $v);
$date = fn($v) => (new DateTime($v))->setTimezone(new DateTimeZone('Indian/Antananarivo'))->format('d/m/Y H:i');
require __DIR__ . '/../partials/entete.php';
?>
<div class="bar">
    <h1>Abonnés à la newsletter</h1>
    <?php if ($abonnes): ?>
        <input id="recherche" type="search" placeholder="Rechercher un e-mail" aria-label="Rechercher un e-mail">
    <?php endif ?>
</div>

<?php if (!$abonnes): ?>
    <p>Aucun abonné pour le moment.</p>
<?php else: ?>
    <p class="info">Nombre d'abonnés : <?= count($abonnes) ?></p>
    <div class="panel table">
        <table>
            <thead>
                <tr>
                    <th>Référence</th>
                    <th>E-mail</th>
                    <th>Langue</th>
                    <th>Statut</th>
                    <th>Inscrit le</th>
                </tr>
            </thead>
            <tbody id="abonnes">
                <?php foreach ($abonnes as $a): ?>
                    <tr>
                        <td><?= $e($a['reference']) ?></td>
                        <td><?= $e($a['email']) ?></td>
                        <td><?= $a['langue'] === 'en' ? 'Anglais' : 'Français' ?></td>
                        <td><span class="badge <?= $a['actif'] ? 'on' : '' ?>"><?= $a['actif'] ? 'Actif' : 'Inactif' ?></span>
                        </td>
                        <td><?= $e($date($a['inscrit_le'])) ?></td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
        <p id="vide" hidden>Aucun abonné ne correspond à cette recherche.</p>
    </div>
<?php endif ?>
</main>
</div>
</body>

</html>