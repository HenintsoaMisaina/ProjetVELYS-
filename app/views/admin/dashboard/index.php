<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Tableau de bord · Admin VELYS</title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>

<body class="min-h-screen bg-[#FDF8EE] p-6">
    <h1 class="text-2xl font-bold text-[#0B3D5C]">Tableau de bord</h1>
    <a href="/admin/temoignages" class="block mt-4 underline">Gérer les témoignages</a>
    <a href="/admin/abonnes" class="block mt-4 underline">Voir les abonnés à la newsletter</a>
    <form action="/admin/logout" method="POST" class="mt-4">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
        <button type="submit" class="rounded-full bg-[#D9B45C] text-[#0B3D5C] px-6 py-2 font-medium cursor-pointer">
            Se déconnecter
        </button>
    </form>
</body>

</html>