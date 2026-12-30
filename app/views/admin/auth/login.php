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
    <title>Connexion · Admin VELYS</title>
    <script src="/assets/js/js_admin.js" defer></script>
</head>

<body>
    <main class="login">
        <div class="login-brand">
            <img src="/assets/images/logo-velys-blanc.png" alt="VELYS Travel" width="320" height="266">
            <div>
                <p class="script">Tonga soa.</p>
                <p>Bienvenue dans les coulisses de VELYS Travel. Les témoignages et les abonnés vous attendent.</p>
                <svg class="trail" viewBox="0 0 600 60" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0 40C150-10 300 80 450 30S560 20 600 10" />
                </svg>
                <p>Vous rêvez, nous organisons !</p>
            </div>
        </div>
        <form action="/admin/login" method="POST" class="login-form">
            <h1>Heureux de vous revoir</h1>
            <p>Connectez-vous pour préparer les prochains beaux souvenirs.</p>
            <?php if (!empty($erreur)): ?>
                <p class="error" role="alert"><?= htmlspecialchars($erreur) ?></p>
            <?php endif ?>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
            <label>E-mail <input type="email" name="email" required autocomplete="username"></label>
            <label>Mot de passe <input id="mdp" type="password" name="mot_de_passe" required
                    autocomplete="current-password"></label>
            <button type="button" id="toggle-mdp" class="voir" aria-pressed="false">Afficher le mot de passe</button>
            <button class="btn">Se connecter</button>
            <a class="retour" href="/">Retour au site</a>
        </form>
    </main>
</body>

</html>