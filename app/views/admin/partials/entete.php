<?php
$chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$menu = [
    '/admin/tableau-de-bord' => 'Tableau de bord',
    '/admin/temoignages' => 'Témoignages',
    '/admin/abonnes' => 'Abonnés',
];
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <link
        href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&family=Marcellus&family=Montserrat:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style_admin.css">
    <title>Admin VELYS</title>
    <script src="/assets/js/js_admin.js" defer></script>
</head>

<body>
    <div class="app">
        <aside>
            <img src="/assets/images/logo-velys-blanc.png" alt="VELYS Travel" width="180" height="150">
            <nav>
                <?php foreach ($menu as $url => $nom): ?>
                    <a href="<?= $url ?>" <?= strpos($chemin, $url) === 0 ? 'aria-current="page"' : '' ?>><?= $nom ?></a>
                <?php endforeach ?>
            </nav>
            <form action="/admin/logout" method="POST">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                <button class="logout">Se déconnecter</button>
            </form>
        </aside>
        <main>