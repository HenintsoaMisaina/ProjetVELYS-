<?php $e = fn($s): string => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); ?>
<p><?= $e($t['mail.agence.intro']) ?></p>

<table cellpadding="6" style="border-collapse: collapse;">
<?php foreach ($lignes as $libelle => $valeur): ?>
    <tr>
        <td style="border: 1px solid #ddd;"><strong><?= $e($libelle) ?></strong></td>
        <td style="border: 1px solid #ddd;"><?= nl2br($e($valeur)) ?></td>
    </tr>
<?php endforeach; ?>
</table>