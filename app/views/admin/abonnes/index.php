<?php
$e = fn($v) => htmlspecialchars((string) $v);
$date = fn($v) => (new DateTime($v))->setTimezone(new DateTimeZone('Indian/Antananarivo'))->format('d/m/Y H:i');
require __DIR__ . '/../partials/entete.php';
?>
<h1 class="text-2xl font-bold my-4">Abonnés à la newsletter</h1>

<?php if (!$abonnes): ?>
    <p>Aucun abonné pour le moment.</p>
<?php else: ?>
    <p class="mb-4">Nombre d'abonnés : <?= count($abonnes) ?></p>
    <div class="overflow-x-auto rounded-2xl bg-white shadow-sm">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b border-[#0B3D5C]/20">
                    <th class="p-3">Référence</th>
                    <th class="p-3">E-mail</th>
                    <th class="p-3">Langue</th>
                    <th class="p-3">Statut</th>
                    <th class="p-3">Inscrit le</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($abonnes as $a): ?>
                    <tr class="border-b border-[#0B3D5C]/10">
                        <td class="p-3"><?= $e($a['reference']) ?></td>
                        <td class="p-3"><?= $e($a['email']) ?></td>
                        <td class="p-3"><?= $a['langue'] === 'en' ? 'Anglais' : 'Français' ?></td>
                        <td class="p-3"><?= $a['actif'] ? 'Actif' : 'Inactif' ?></td>
                        <td class="p-3 whitespace-nowrap"><?= $e($date($a['inscrit_le'])) ?></td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
<?php endif ?>
</main>
</body>

</html>