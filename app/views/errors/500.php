<?php $en = str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/en'); ?>
<!DOCTYPE html>
<html lang="<?= $en ? 'en' : 'fr' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>500 · VELYS Travel</title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body class="min-h-screen flex items-center justify-center bg-stone-50 text-stone-800 p-6 text-center">
    <main>
        <p class="text-6xl font-serif font-bold text-amber-600">500</p>
        <h1 class="mt-4 text-2xl font-serif font-bold">
            <?= $en ? 'Something went wrong' : 'Une erreur est survenue' ?>
        </h1>
        <p class="mt-2 text-stone-600">
            <?= $en ? 'Please try again in a moment.' : 'Merci de réessayer dans un instant.' ?>
        </p>
        <a href="<?= $en ? '/en' : '/fr' ?>" class="mt-8 inline-block rounded-lg bg-amber-500 px-6 py-3 font-semibold">
            <?= $en ? 'Back to home' : 'Retour à l\'accueil' ?>
        </a>
    </main>
</body>
</html>