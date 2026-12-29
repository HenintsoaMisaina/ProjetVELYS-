<?php
/**
 * Layout public principal : VELYS Travel
 * Fichier : app/views/layouts/main.php
 *
 * Variables attendues / optionnelles depuis les contrôleurs :
 * @var string $content      HTML rendu de la vue courante (ex: travels/index.php, why-velys/index.php, contact/index.php)
 * @var string $lang         ('fr' ou 'en')
 * @var string $pageTitle    Titre SEO de la page
 * @var string $metaDesc     Méta-description SEO de la page
 * @var string $frUrl        URL équivalente en français (pour sélecteur de langue & hreflang)
 * @var string $enUrl        URL équivalente en anglais (pour sélecteur de langue & hreflang)
 * @var string $canonicalUrl URL canonique courante
 * @var string $csrfToken    Jeton CSRF (pour le formulaire newsletter)
 */

$lang = ($lang ?? 'fr') === 'en' ? 'en' : 'fr';
$isEn = ($lang === 'en');
$content = $content ?? '';

$e = static fn(?string $str): string => htmlspecialchars((string) $str, ENT_QUOTES, 'UTF-8');

// URLs par défaut des 8 pages publiques (à surcharger depuis le contrôleur si besoin)
$routesMap = [
    'home' => ['fr' => '/fr', 'en' => '/en'],
    'about' => ['fr' => '/fr/a-propos', 'en' => '/en/about'],
    'services' => ['fr' => '/fr/services', 'en' => '/en/services'],
    'travels' => ['fr' => '/fr/voyages', 'en' => '/en/travels'],
    'process' => ['fr' => '/fr/comment-ca-marche', 'en' => '/en/how-it-works'],
    'why-velys' => ['fr' => '/fr/pourquoi-velys', 'en' => '/en/why-velys'],
    'faq' => ['fr' => '/fr/faq', 'en' => '/en/faq'],
    'contact' => ['fr' => '/fr/contact', 'en' => '/en/contact'],
];

// Détection simple de la section active pour le sélecteur de langue
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$matchedKey = 'home';
foreach ($routesMap as $key => $urls) {
    if ($currentPath === $urls['fr'] || $currentPath === $urls['en']) {
        $matchedKey = $key;
        break;
    }
}

$frUrl = $frUrl ?? $routesMap[$matchedKey]['fr'];
$enUrl = $enUrl ?? $routesMap[$matchedKey]['en'];
$activeUrl = $isEn ? $enUrl : $frUrl;
$canonicalUrl = $canonicalUrl ?? $activeUrl;
$base = rtrim((string) Flight::get('site.url'), '/');

$pageTitle = $pageTitle ?? ($isEn
    ? 'VELYS Travel · More than a trip, an experience'
    : 'VELYS Travel · Agence de voyages sur mesure');

$metaDesc = $metaDesc ?? ($isEn
    ? 'Tailor-made trips and group getaways: VELYS Travel designs and organizes experiences that fit you. Request your quote.'
    : 'Voyages sur mesure et escapades en groupe : VELYS Travel imagine et organise des séjours qui vous ressemblent. Demandez votre devis.');

$navItems = $isEn ? [
    ['label' => 'Home', 'url' => $routesMap['home']['en'], 'key' => 'home'],
    ['label' => 'Our services', 'url' => $routesMap['services']['en'], 'key' => 'services'],
    ['label' => 'Your travels', 'url' => $routesMap['travels']['en'], 'key' => 'travels'],
    ['label' => 'How it works', 'url' => $routesMap['process']['en'], 'key' => 'process'],
    ['label' => 'Why VELYS', 'url' => $routesMap['why-velys']['en'], 'key' => 'why-velys'],
    ['label' => 'FAQ', 'url' => $routesMap['faq']['en'], 'key' => 'faq'],
    ['label' => 'About', 'url' => $routesMap['about']['en'], 'key' => 'about'],
    ['label' => 'Contact', 'url' => $routesMap['contact']['en'], 'key' => 'contact'],
] : [
    ['label' => 'Accueil', 'url' => $routesMap['home']['fr'], 'key' => 'home'],
    ['label' => 'Nos services', 'url' => $routesMap['services']['fr'], 'key' => 'services'],
    ['label' => 'Vos voyages', 'url' => $routesMap['travels']['fr'], 'key' => 'travels'],
    ['label' => 'Comment ça marche', 'url' => $routesMap['process']['fr'], 'key' => 'process'],
    ['label' => 'Pourquoi VELYS', 'url' => $routesMap['why-velys']['fr'], 'key' => 'why-velys'],
    ['label' => 'FAQ', 'url' => $routesMap['faq']['fr'], 'key' => 'faq'],
    ['label' => 'À propos', 'url' => $routesMap['about']['fr'], 'key' => 'about'],
    ['label' => 'Contact', 'url' => $routesMap['contact']['fr'], 'key' => 'contact'],
];

$whatsappUrl = 'https://wa.me/261325637184'; // À remplacer par le numéro WhatsApp validé par le client
$newsletterAction = $isEn ? '/en/newsletter' : '/fr/newsletter';
$csrfToken = $csrfToken ?? ($_SESSION['csrf_token'] ?? '');
?>
<!DOCTYPE html>
<html lang="<?= $e($lang) ?>" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $e($pageTitle) ?></title>
    <meta name="description" content="<?= $e($metaDesc) ?>">

    <!-- SEO & Balises hreflang bilingues -->
    <link rel="canonical" href="<?= $e($base . $canonicalUrl) ?>">
    <link rel="alternate" hreflang="fr" href="<?= $e($base . $frUrl) ?>">
    <link rel="alternate" hreflang="en" href="<?= $e($base . $enUrl) ?>">
    <link rel="alternate" hreflang="x-default" href="<?= $e($base . $frUrl) ?>">

    <!-- Feuille de style compilée Tailwind CSS -->
    <link rel="stylesheet" href="/assets/css/app.css">
</head>

<body class="bg-stone-50 text-stone-800 antialiased flex flex-col min-h-screen">

    <!-- Barre de navigation principale -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-stone-200/80 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-18 lg:h-20">

                <!-- Marque / Logo -->
                <a href="<?= $e($isEn ? '/en' : '/fr') ?>" class="flex flex-col leading-none group">
                    <span
                        class="font-serif text-xl sm:text-2xl font-bold tracking-tight text-stone-900 group-hover:text-amber-700 transition">
                        VELYS TRAVEL
                    </span>
                    <span class="text-[11px] text-stone-500 tracking-wide mt-0.5 hidden sm:block">
                        More than a trip, an experience.
                    </span>
                </a>

                <!-- Menu desktop -->
                <nav aria-label="<?= $e($isEn ? 'Main navigation' : 'Navigation principale') ?>"
                    class="hidden lg:flex items-center gap-6">
                    <?php foreach ($navItems as $item): ?>
                        <?php $isActive = ($matchedKey === $item['key']); ?>
                        <a href="<?= $e($item['url']) ?>" class="text-sm font-medium transition py-1 border-b-2 <?= $isActive
                              ? 'text-amber-700 border-amber-600'
                              : 'text-stone-700 border-transparent hover:text-amber-700' ?>">
                            <?= $e($item['label']) ?>
                        </a>
                    <?php endforeach; ?>
                </nav>

                <!-- Actions droite : Sélecteur de langue + Bouton Devis + Burger mobile -->
                <div class="flex items-center gap-3">

                    <!-- Sélecteur de langue FR / EN -->
                    <div class="inline-flex items-center rounded-lg border border-stone-200 bg-stone-100 p-0.5 text-xs font-semibold"
                        role="group" aria-label="<?= $e($isEn ? 'Language switcher' : 'Sélecteur de langue') ?>">
                        <a href="<?= $e($frUrl) ?>"
                            class="px-2.5 py-1.5 rounded-md transition <?= !$isEn ? 'bg-white text-stone-900 shadow-2xs' : 'text-stone-600 hover:text-stone-900' ?>">
                            FR
                        </a>
                        <a href="<?= $e($enUrl) ?>"
                            class="px-2.5 py-1.5 rounded-md transition <?= $isEn ? 'bg-white text-stone-900 shadow-2xs' : 'text-stone-600 hover:text-stone-900' ?>">
                            EN
                        </a>
                    </div>

                    <!-- Bouton CTA principal -->
                    <a href="<?= $e($isEn ? $routesMap['contact']['en'] : $routesMap['contact']['fr']) ?>"
                        class="hidden sm:inline-flex items-center justify-center px-4 py-2.5 rounded-lg bg-amber-500 hover:bg-amber-400 text-stone-950 text-sm font-semibold transition shadow-2xs">
                        <?= $e($isEn ? 'Request a quote' : 'Demander un devis') ?>
                    </a>

                    <!-- Bouton menu mobile -->
                    <button type="button" id="mobile-menu-toggle" aria-expanded="false" aria-controls="mobile-menu"
                        aria-label="<?= $e($isEn ? 'Open menu' : 'Ouvrir le menu') ?>"
                        class="lg:hidden inline-flex items-center justify-center p-2 rounded-lg text-stone-700 hover:bg-stone-100 transition cursor-pointer">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Menu mobile déroulant -->
        <div id="mobile-menu" class="hidden lg:hidden border-t border-stone-200 bg-white">
            <div class="px-4 py-4 space-y-2">
                <?php foreach ($navItems as $item): ?>
                    <?php $isActive = ($matchedKey === $item['key']); ?>
                    <a href="<?= $e($item['url']) ?>" class="block px-3 py-2.5 rounded-lg text-sm font-medium <?= $isActive
                          ? 'bg-amber-50 text-amber-800 font-semibold'
                          : 'text-stone-700 hover:bg-stone-100' ?>">
                        <?= $e($item['label']) ?>
                    </a>
                <?php endforeach; ?>
                <div class="pt-2">
                    <a href="<?= $e($isEn ? $routesMap['contact']['en'] : $routesMap['contact']['fr']) ?>"
                        class="block w-full text-center px-4 py-3 rounded-lg bg-amber-500 hover:bg-amber-400 text-stone-950 text-sm font-semibold transition">
                        <?= $e($isEn ? 'Request a quote' : 'Demander un devis') ?>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Contenu principal de la page -->
    <main class="flex-1">
        <?= $content ?>
    </main>

    <!-- Bandeau newsletter -->
    <?php
    // Message de retour après inscription (affiché une seule fois)
    $flash = $_SESSION['newsletter_flash'] ?? null;
    unset($_SESSION['newsletter_flash']);
    ?>
    <section id="newsletter" class="bg-amber-50 border-t border-amber-200/70 py-14">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <?php if ($flash): ?>
                <p role="status"
                    class="mb-6 rounded-lg px-4 py-3 text-sm <?= $flash['ok'] ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' ?>">
                    <?= $e($flash['message']) ?>
                </p>
            <?php endif; ?>
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <div class="max-w-xl">
                    <h2 class="text-xl sm:text-2xl font-serif font-bold text-stone-900">
                        <?= $e($isEn ? 'Craving an escape in your inbox?' : 'Envie d\'évasion dans votre boîte mail ?') ?>
                    </h2>
                    <p class="mt-1.5 text-sm sm:text-base text-stone-600">
                        <?= $e(
                            $isEn
                            ? 'Travel ideas, great finds, and group departures: get our inspirations once a month.'
                            : 'Idées de voyages, bons plans et départs en groupe : recevez nos inspirations une fois par mois.'
                        ) ?>
                    </p>
                </div>

                <form action="<?= $e($newsletterAction) ?>" method="POST"
                    class="flex flex-col sm:flex-row gap-3 w-full lg:w-auto">
                    <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
                    <input type="hidden" name="langue" value="<?= $e($lang) ?>">
                    <label for="newsletter-email" class="sr-only">
                        <?= $e($isEn ? 'Your email address' : 'Votre adresse e-mail') ?>
                    </label>
                    <input type="email" id="newsletter-email" name="email" required
                        placeholder="<?= $e($isEn ? 'Enter your email' : 'Votre adresse e-mail') ?>"
                        class="w-full sm:w-64 rounded-lg border border-stone-300 bg-white px-4 py-3 text-sm text-stone-900 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 outline-none">
                    <button type="submit"
                        class="px-6 py-3 rounded-lg bg-stone-900 hover:bg-amber-600 text-white text-sm font-semibold transition whitespace-nowrap cursor-pointer">
                        <?= $e($isEn ? 'Subscribe' : 'Je m\'inscris') ?>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Pied de page -->
    <footer class="bg-stone-950 text-stone-300 pt-16 pb-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-stone-800">

                <!-- Identité & Signature -->
                <div class="md:col-span-5 space-y-4">
                    <div class="font-serif text-2xl font-bold text-white">
                        VELYS TRAVEL
                    </div>
                    <p class="text-amber-300 text-sm font-medium italic">
                        More than a trip, an experience.
                    </p>
                    <p class="text-sm text-stone-400 leading-relaxed max-w-md">
                        <?= $e(
                            $isEn
                            ? 'Tailor-made trips and group getaways, carefully organized from the first idea to the last memories.'
                            : 'Des voyages sur mesure et des escapades en groupe, organisés avec soin, de la première idée aux derniers souvenirs.'
                        ) ?>
                    </p>
                </div>

                <!-- Liens utiles -->
                <div class="md:col-span-4">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-stone-400 mb-4">
                        <?= $e($isEn ? 'Navigation' : 'Liens utiles') ?>
                    </h3>
                    <ul class="grid grid-cols-2 gap-y-2.5 gap-x-4 text-sm">
                        <li><a href="<?= $e($isEn ? $routesMap['services']['en'] : $routesMap['services']['fr']) ?>"
                                class="hover:text-amber-300 transition"><?= $e($isEn ? 'Our services' : 'Nos services') ?></a>
                        </li>
                        <li><a href="<?= $e($isEn ? $routesMap['travels']['en'] : $routesMap['travels']['fr']) ?>"
                                class="hover:text-amber-300 transition"><?= $e($isEn ? 'Your travels' : 'Vos voyages') ?></a>
                        </li>
                        <li><a href="<?= $e($isEn ? $routesMap['process']['en'] : $routesMap['process']['fr']) ?>"
                                class="hover:text-amber-300 transition"><?= $e($isEn ? 'How it works' : 'Comment ça marche') ?></a>
                        </li>
                        <li><a href="<?= $e($isEn ? $routesMap['faq']['en'] : $routesMap['faq']['fr']) ?>"
                                class="hover:text-amber-300 transition">FAQ</a></li>
                        <li><a href="<?= $e($isEn ? $routesMap['contact']['en'] : $routesMap['contact']['fr']) ?>"
                                class="hover:text-amber-300 transition">Contact</a></li>
                        <li><a href="<?= $e($isEn ? '/en/legal-notice' : '/fr/mentions-legales') ?>"
                                class="hover:text-amber-300 transition"><?= $e($isEn ? 'Legal notice' : 'Mentions légales') ?></a>
                        </li>
                        <li class="col-span-2"><a
                                href="<?= $e($isEn ? '/en/privacy-policy' : '/fr/politique-de-confidentialite') ?>"
                                class="hover:text-amber-300 transition"><?= $e($isEn ? 'Privacy policy' : 'Politique de confidentialité') ?></a>
                        </li>
                    </ul>
                </div>

                <!-- Réseaux sociaux -->
                <div class="md:col-span-3">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-stone-400 mb-4">
                        <?= $e($isEn ? 'Follow us' : 'Réseaux sociaux') ?>
                    </h3>
                    <div class="flex flex-wrap gap-3 text-sm">
                        <a href="#" rel="noopener noreferrer"
                            class="px-3.5 py-2 rounded-lg bg-stone-900 hover:bg-stone-800 border border-stone-800 text-stone-200 transition">Facebook</a>
                        <a href="#" rel="noopener noreferrer"
                            class="px-3.5 py-2 rounded-lg bg-stone-900 hover:bg-stone-800 border border-stone-800 text-stone-200 transition">Instagram</a>
                        <a href="#" rel="noopener noreferrer"
                            class="px-3.5 py-2 rounded-lg bg-stone-900 hover:bg-stone-800 border border-stone-800 text-stone-200 transition">TikTok</a>
                    </div>
                </div>
            </div>

            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-stone-500">
                <p>
                    &copy; 2026 VELYS Travel. <?= $e($isEn ? 'All rights reserved.' : 'Tous droits réservés.') ?>
                </p>
                <p>VELYS TRAVEL &mdash; More than a trip, an experience.</p>
            </div>
        </div>
    </footer>

    <!-- Bouton WhatsApp flottant en bas à droite -->
    <a href="<?= $e($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer"
        aria-label="<?= $e($isEn ? 'A question? Message us on WhatsApp' : 'Une question ? Écrivez-nous sur WhatsApp') ?>"
        class="fixed bottom-5 right-5 z-50 inline-flex items-center gap-2.5 px-4 py-3 rounded-full bg-emerald-600 hover:bg-emerald-500 text-white shadow-lg hover:shadow-xl transition">
        <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 24 24">
            <path
                d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824z" />
        </svg>
        <span class="text-xs sm:text-sm font-semibold hidden sm:inline">
            <?= $e($isEn ? 'A question? Message us' : 'Une question ? Écrivez-nous') ?>
        </span>
    </a>

    <!-- Script minimal pour le menu mobile -->
    <script nonce="<?= Flight::get('csp_nonce') ?>">
        (function () {
            const toggleBtn = document.getElementById('mobile-menu-toggle');
            const mobileMenu = document.getElementById('mobile-menu');
            if (!toggleBtn || !mobileMenu) return;

            toggleBtn.addEventListener('click', function () {
                const isOpen = !mobileMenu.classList.contains('hidden');
                mobileMenu.classList.toggle('hidden', isOpen);
                toggleBtn.setAttribute('aria-expanded', String(!isOpen));
            });
        })();
    </script>
</body>

</html>