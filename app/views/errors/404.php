<!DOCTYPE html>
<html lang="<?= $locale ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 · VELYS Travel</title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body class="min-h-screen flex items-center justify-center bg-stone-50 text-stone-800 p-6 text-center">
    <main>
        <p class="text-6xl font-serif font-bold text-amber-600">404</p>
        <h1 class="mt-4 text-2xl font-serif font-bold"><?= htmlspecialchars($t['errors.404_title']) ?></h1>
        <p class="mt-2 text-stone-600"><?= htmlspecialchars($t['errors.404_text']) ?></p>
        <a href="/<?= $locale ?>" class="mt-8 inline-block rounded-lg bg-amber-500 px-6 py-3 font-semibold">
            <?= htmlspecialchars($t['errors.back']) ?>
        </a>
    </main>
</body>
</html>