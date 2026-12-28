<?php $e = fn($s): string => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); ?>
<p><?= $e(sprintf($t['mail.client.hello'], $nom)) ?></p>
<p><?= $e($t['mail.client.body']) ?></p>
<p><?= $e($t['mail.client.sign']) ?></p>