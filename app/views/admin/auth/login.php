<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Connexion · Admin VELYS</title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body class="min-h-screen flex items-center justify-center bg-[#FDF8EE] px-6">

    <main class="w-full max-w-sm bg-white rounded-2xl shadow-sm border border-[#0B3D5C]/10 p-8">
        <h1 class="text-2xl font-bold text-[#0B3D5C] mb-6 text-center">Connexion admin</h1>
        <?php if (!empty($erreur)): ?>
            <p class="mb-4 rounded-lg bg-red-50 px-4 py-2 text-sm text-red-700">
                <?= htmlspecialchars($erreur) ?>
            </p>
        <?php endif; ?>
        <form action="/admin/login" method="POST" class="space-y-4">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

            <label class="block text-sm text-[#0B3D5C]">
                E-mail
                <input type="email" name="email" required autocomplete="username"
                       class="mt-1 w-full rounded-lg border border-[#0B3D5C]/20 px-4 py-2">
            </label>

            <label class="block text-sm text-[#0B3D5C]">
                Mot de passe
                <input type="password" name="mot_de_passe" required autocomplete="current-password"
                       class="mt-1 w-full rounded-lg border border-[#0B3D5C]/20 px-4 py-2">
            </label>

            <button type="submit"
                    class="w-full rounded-full bg-[#D9B45C] text-[#0B3D5C] py-3 font-medium cursor-pointer">
                Se connecter
            </button>
            <p>admin@velys.test</p>
            <p>VelysAdmin2026</p>
        </form>
    </main>

</body>
</html>