<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <link
        href="https://fonts.googleapis.com/css2?family=Caveat:wght@600&family=Marcellus&family=Montserrat:wght@400;500;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style_admin.css">
    <title>Connexion · Admin VELYS</title>
</head>

<body>
    <main class="login">
        <div class="login-brand">
            <img src="/assets/images/logo-velys-blanc.png" alt="VELYS Travel" width="320" height="266">
            <p class="script">Vous rêvez, nous organisons !</p>
        </div>
        <form action="/admin/login" method="POST" class="login-form">
            <h1>Connexion</h1>
            <?php if (!empty($erreur)): ?>
                <p class="error" role="alert"><?= htmlspecialchars($erreur) ?></p>
            <?php endif ?>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
            <label>E-mail <input type="email" name="email" required autocomplete="username"></label>
            <label>Mot de passe <input type="password" name="mot_de_passe" required
                    autocomplete="current-password"></label>
            <button class="btn">Se connecter</button>
        </form>
    </main>
</body>

</html>