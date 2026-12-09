<?php
/**
 * Vue : Contact — Demande de devis (Page 8)
 * Fichier : app/views/contact/index.php
 *
 * Variables optionnelles depuis ContactController :
 * @var string $lang ('fr' ou 'en')
 * @var string $csrfToken
 * @var array  $old       Anciennes valeurs soumises en cas d'erreur de validation
 * @var array  $errors    Messages d'erreur par champ
 * @var bool   $submitted True si la demande vient d'être enregistrée avec succès
 * @var array  $budgets   Tranches de budget depuis PostgreSQL (optionnel)
 * @var array  $services  Services depuis PostgreSQL (optionnel)
 */

$lang = $lang ?? 'fr';
$isEn = ($lang === 'en');
$csrfToken = $csrfToken ?? ($_SESSION['csrf_token'] ?? '');
$old = $old ?? [];
$errors = $errors ?? [];
$submitted = $submitted ?? false;

// Pré-sélection du type de voyage depuis ?type=... (ex: depuis travels/index.php)
$selectedType = $old['type_voyage'] ?? ($_GET['type'] ?? '');
$selectedServices = is_array($old['services'] ?? null) ? $old['services'] : [];

$e = static fn(?string $str): string => htmlspecialchars((string) $str, ENT_QUOTES, 'UTF-8');

$formAction = $isEn ? '/en/contact' : '/fr/contact';

// Options du champ "Type de voyage" (Page 8)
$tripTypes = $isEn ? [
    'solo' => 'Solo',
    'couple' => 'Couple',
    'amis' => 'With friends',
    'famille' => 'With family',
    'groupe' => 'Group',
    'entreprise' => 'Company / Association',
] : [
    'solo' => 'Solo',
    'couple' => 'Couple',
    'amis' => 'Entre amis',
    'famille' => 'En famille',
    'groupe' => 'Groupe',
    'entreprise' => 'Entreprise / Association',
];

// Options du champ "Budget approximatif par personne" (fallback si non passé depuis la BDD)
$budgetOptions = !empty($budgets) ? $budgets : ($isEn ? [
    'moins_500' => 'Under €500',
    '500_1000' => '€500 – €1,000',
    '1000_2500' => '€1,000 – €2,500',
    'plus_2500' => 'Over €2,500',
    'a_definir' => 'To be defined together',
] : [
    'moins_500' => 'Moins de 500 €',
    '500_1000' => '500 € – 1 000 €',
    '1000_2500' => '1 000 € – 2 500 €',
    'plus_2500' => 'Plus de 2 500 €',
    'a_definir' => 'À définir ensemble',
]);

// Cases à cocher "Services souhaités" (Page 8)
$serviceOptions = !empty($services) ? $services : ($isEn ? [
    'voyage_complet' => 'Full tailor-made trip',
    'hebergement' => 'Accommodation & hotels',
    'transferts' => 'Transfers & transportation',
    'excursions' => 'Excursions & activities',
    'restaurants' => 'Restaurants & culinary experiences',
    'circuit' => 'Personalized itinerary / tour',
] : [
    'voyage_complet' => 'Voyage complet',
    'hebergement' => 'Hébergement',
    'transferts' => 'Transferts',
    'excursions' => 'Excursions',
    'restaurants' => 'Restaurants',
    'circuit' => 'Circuit',
]);

// Liste "Comment nous avez-vous connus ?"
$referralSources = $isEn ? [
    'instagram' => 'Instagram',
    'facebook' => 'Facebook',
    'tiktok' => 'TikTok',
    'bouche_oreille' => 'Word of mouth / Recommendation',
    'google' => 'Google search',
    'autre' => 'Other',
] : [
    'instagram' => 'Instagram',
    'facebook' => 'Facebook',
    'tiktok' => 'TikTok',
    'bouche_oreille' => 'Bouche-à-oreille / Recommandation',
    'google' => 'Recherche Google',
    'autre' => 'Autre',
];
?>

<!-- En-tête de page (Hero éditorial) -->
<section class="relative bg-stone-900 text-white py-20 lg:py-24 overflow-hidden">
    <div class="absolute inset-0 opacity-35">
        <img src="/assets/images/hero/contact-hero.jpg"
            alt="<?= $e($isEn ? 'Plan your custom trip with VELYS Travel' : 'Préparez votre voyage sur mesure avec VELYS Travel') ?>"
            class="w-full h-full object-cover">
    </div>
    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <p class="text-amber-300 uppercase tracking-widest text-xs sm:text-sm font-semibold mb-3">
            VELYS TRAVEL &middot; More than a trip, an experience
        </p>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-serif font-bold tracking-tight mb-5">
            <?= $e($isEn ? 'Tell us about your travel wishes.' : 'Parlez-nous de vos envies.') ?>
        </h1>
        <p class="text-lg sm:text-xl text-stone-200 max-w-2xl mx-auto leading-relaxed">
            <?= $e(
                $isEn
                ? 'Even if your project is still just an idea, write to us. We will get back to you within 48 hours with a tailored proposal.'
                : 'Même si votre projet n\'est encore qu\'une idée, écrivez-nous. Nous revenons vers vous sous 48 h avec une proposition personnalisée.'
            ) ?>
        </p>
    </div>
</section>

<!-- Contenu principal : Formulaire + Coordonnées -->
<section class="py-16 lg:py-24 bg-stone-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">

            <!-- Colonne gauche : Formulaire de demande de devis (8 colonnes) -->
            <div class="lg:col-span-8 bg-white rounded-2xl p-6 sm:p-10 border border-stone-200/80 shadow-sm">

                <?php if ($submitted): ?>
                    <div class="mb-8 p-6 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900">
                        <div class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div>
                                <h2 class="font-semibold text-lg">
                                    <?= $e($isEn ? 'Request received!' : 'Demande envoyée !') ?>
                                </h2>
                                <p class="mt-1 text-sm sm:text-base leading-relaxed">
                                    <?= $e(
                                        $isEn
                                        ? 'Thank you! Your request has arrived safely. A VELYS advisor will contact you within 48 hours. In the meantime, let yourself dream...'
                                        : 'Merci ! Votre demande est bien arrivée. Un conseiller VELYS vous contacte sous 48 h. En attendant, laissez-vous rêver…'
                                    ) ?>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($errors)): ?>
                    <div class="mb-8 p-5 rounded-xl bg-red-50 border border-red-200 text-red-900 text-sm">
                        <p class="font-semibold mb-1">
                            <?= $e($isEn ? 'Please check the highlighted fields:' : 'Merci de vérifier les champs indiqués ci-dessous :') ?>
                        </p>
                        <ul class="list-disc list-inside space-y-1">
                            <?php foreach ($errors as $errorMsg): ?>
                                <li><?= $e($errorMsg) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= $e($formAction) ?>" method="POST" class="space-y-6" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
                    <input type="hidden" name="langue" value="<?= $e($lang) ?>">

                    <!-- Anti-spam honeypot invisible -->
                    <div class="hidden" aria-hidden="true">
                        <label for="website">Website</label>
                        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <!-- Identité & Contact -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="sm:col-span-2">
                            <label for="nom_complet" class="block text-sm font-medium text-stone-800 mb-1.5">
                                <?= $e($isEn ? 'Full name' : 'Nom et prénom') ?> <span class="text-amber-600">*</span>
                            </label>
                            <input type="text" id="nom_complet" name="nom_complet" required
                                value="<?= $e($old['nom_complet'] ?? '') ?>"
                                placeholder="<?= $e($isEn ? 'e.g. Camille Laurent' : 'Ex. Camille Laurent') ?>"
                                class="w-full rounded-lg border border-stone-300 px-4 py-3 text-stone-900 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 outline-none transition">
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-stone-800 mb-1.5">
                                <?= $e($isEn ? 'Email address' : 'E-mail') ?> <span class="text-amber-600">*</span>
                            </label>
                            <input type="email" id="email" name="email" required value="<?= $e($old['email'] ?? '') ?>"
                                placeholder="vous@exemple.com"
                                class="w-full rounded-lg border border-stone-300 px-4 py-3 text-stone-900 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 outline-none transition">
                        </div>

                        <div>
                            <label for="telephone" class="block text-sm font-medium text-stone-800 mb-1.5">
                                <?= $e($isEn ? 'Phone / WhatsApp' : 'Téléphone / WhatsApp') ?> <span
                                    class="text-amber-600">*</span>
                            </label>
                            <input type="tel" id="telephone" name="telephone" required
                                value="<?= $e($old['telephone'] ?? '') ?>" placeholder="+261 34 00 000 00"
                                class="w-full rounded-lg border border-stone-300 px-4 py-3 text-stone-900 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 outline-none transition">
                        </div>
                    </div>

                    <!-- Type de voyage & Destination -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label for="type_voyage" class="block text-sm font-medium text-stone-800 mb-1.5">
                                <?= $e($isEn ? 'Type of trip' : 'Type de voyage') ?> <span
                                    class="text-amber-600">*</span>
                            </label>
                            <select id="type_voyage" name="type_voyage" required
                                class="w-full rounded-lg border border-stone-300 px-4 py-3 text-stone-900 bg-white focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 outline-none transition">
                                <option value="">
                                    <?= $e($isEn ? 'Select a travel style...' : 'Choisissez un type de voyage...') ?>
                                </option>
                                <?php foreach ($tripTypes as $value => $label): ?>
                                    <option value="<?= $e($value) ?>" <?= $selectedType === $value ? 'selected' : '' ?>>
                                        <?= $e($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label for="destination" class="block text-sm font-medium text-stone-800 mb-1.5">
                                <?= $e($isEn ? 'Desired destination' : 'Destination souhaitée') ?>
                            </label>
                            <input type="text" id="destination" name="destination"
                                value="<?= $e($old['destination'] ?? '') ?>"
                                placeholder="<?= $e($isEn ? 'Or "I don\'t know yet"' : 'Ou « Je ne sais pas encore »') ?>"
                                class="w-full rounded-lg border border-stone-300 px-4 py-3 text-stone-900 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 outline-none transition">
                        </div>
                    </div>

                    <!-- Dates ou période souhaitée -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                        <div>
                            <label for="date_depart" class="block text-sm font-medium text-stone-800 mb-1.5">
                                <?= $e($isEn ? 'Departure date' : 'Date de départ') ?>
                            </label>
                            <input type="date" id="date_depart" name="date_depart"
                                value="<?= $e($old['date_depart'] ?? '') ?>"
                                class="w-full rounded-lg border border-stone-300 px-4 py-3 text-stone-900 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 outline-none transition">
                        </div>

                        <div>
                            <label for="date_retour" class="block text-sm font-medium text-stone-800 mb-1.5">
                                <?= $e($isEn ? 'Return date' : 'Date de retour') ?>
                            </label>
                            <input type="date" id="date_retour" name="date_retour"
                                value="<?= $e($old['date_retour'] ?? '') ?>"
                                class="w-full rounded-lg border border-stone-300 px-4 py-3 text-stone-900 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 outline-none transition">
                        </div>

                        <div>
                            <label for="periode_souhaitee" class="block text-sm font-medium text-stone-800 mb-1.5">
                                <?= $e($isEn ? 'Or flexible period' : 'Ou période souhaitée') ?>
                            </label>
                            <input type="text" id="periode_souhaitee" name="periode_souhaitee"
                                value="<?= $e($old['periode_souhaitee'] ?? '') ?>"
                                placeholder="<?= $e($isEn ? 'e.g. Summer 2027' : 'Ex. Été 2027') ?>"
                                class="w-full rounded-lg border border-stone-300 px-4 py-3 text-stone-900 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 outline-none transition">
                        </div>
                    </div>

                    <!-- Nombre de voyageurs & Budget -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                        <div>
                            <label for="nb_adultes" class="block text-sm font-medium text-stone-800 mb-1.5">
                                <?= $e($isEn ? 'Adults' : 'Adultes') ?> <span class="text-amber-600">*</span>
                            </label>
                            <input type="number" id="nb_adultes" name="nb_adultes" min="1" max="100" required
                                value="<?= $e((string) ($old['nb_adultes'] ?? '2')) ?>"
                                class="w-full rounded-lg border border-stone-300 px-4 py-3 text-stone-900 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 outline-none transition">
                        </div>

                        <div>
                            <label for="nb_enfants" class="block text-sm font-medium text-stone-800 mb-1.5">
                                <?= $e($isEn ? 'Children' : 'Enfants') ?> <span class="text-amber-600">*</span>
                            </label>
                            <input type="number" id="nb_enfants" name="nb_enfants" min="0" max="100" required
                                value="<?= $e((string) ($old['nb_enfants'] ?? '0')) ?>"
                                class="w-full rounded-lg border border-stone-300 px-4 py-3 text-stone-900 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 outline-none transition">
                        </div>

                        <div>
                            <label for="budget" class="block text-sm font-medium text-stone-800 mb-1.5">
                                <?= $e($isEn ? 'Approx. budget / person' : 'Budget approx. / personne') ?>
                            </label>
                            <select id="budget" name="budget"
                                class="w-full rounded-lg border border-stone-300 px-4 py-3 text-stone-900 bg-white focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 outline-none transition">
                                <option value="">
                                    <?= $e($isEn ? 'Select a range...' : 'Sélectionner une tranche...') ?>
                                </option>
                                <?php foreach ($budgetOptions as $value => $label): ?>
                                    <option value="<?= $e((string) $value) ?>" <?= (($old['budget'] ?? '') == $value) ? 'selected' : '' ?>>
                                        <?= $e($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Services souhaités (Cases à cocher) -->
                    <div>
                        <span class="block text-sm font-medium text-stone-800 mb-3">
                            <?= $e($isEn ? 'Desired services' : 'Services souhaités') ?>
                        </span>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                            <?php foreach ($serviceOptions as $value => $label): ?>
                                <label
                                    class="flex items-center gap-2.5 p-3 rounded-lg border border-stone-200 hover:border-amber-400 cursor-pointer transition bg-stone-50/60">
                                    <input type="checkbox" name="services[]" value="<?= $e((string) $value) ?>"
                                        <?= in_array((string) $value, $selectedServices, true) ? 'checked' : '' ?>
                                        class="w-4 h-4 text-amber-600 border-stone-300 rounded focus:ring-amber-500">
                                    <span class="text-sm text-stone-700"><?= $e($label) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Vos envies en quelques mots -->
                    <div>
                        <label for="message" class="block text-sm font-medium text-stone-800 mb-1.5">
                            <?= $e($isEn ? 'Your wishes in a few words' : 'Vos envies en quelques mots') ?>
                        </label>
                        <textarea id="message" name="message" rows="4" placeholder="<?= $e(
                            $isEn
                            ? 'Atmosphere, pace, special occasion, activities you dream of...'
                            : 'Ambiance recherchée, rythme, occasion spéciale, activités dont vous rêvez...'
                        ) ?>"
                            class="w-full rounded-lg border border-stone-300 px-4 py-3 text-stone-900 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 outline-none transition"><?= $e($old['message'] ?? '') ?></textarea>
                    </div>

                    <!-- Comment nous avez-vous connus ? -->
                    <div>
                        <label for="source" class="block text-sm font-medium text-stone-800 mb-1.5">
                            <?= $e($isEn ? 'How did you hear about us?' : 'Comment nous avez-vous connus ?') ?>
                        </label>
                        <select id="source" name="source"
                            class="w-full rounded-lg border border-stone-300 px-4 py-3 text-stone-900 bg-white focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 outline-none transition">
                            <option value="">
                                <?= $e($isEn ? 'Choose an option...' : 'Choisir une option...') ?>
                            </option>
                            <?php foreach ($referralSources as $value => $label): ?>
                                <option value="<?= $e($value) ?>" <?= (($old['source'] ?? '') === $value) ? 'selected' : '' ?>>
                                    <?= $e($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Mention confidentialité + Bouton d'envoi -->
                    <div class="pt-2 space-y-4">
                        <p class="text-xs sm:text-sm text-stone-500">
                            <?= $e(
                                $isEn
                                ? 'Your information is used solely to prepare your quote and is never shared with third parties.'
                                : 'Vos informations servent uniquement à préparer votre devis. Elles ne sont jamais transmises à des tiers.'
                            ) ?>
                        </p>

                        <button type="submit"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-4 rounded-lg bg-stone-900 hover:bg-amber-600 text-white font-semibold transition shadow-sm cursor-pointer">
                            <span><?= $e($isEn ? 'Send my request' : 'Envoyer ma demande') ?></span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Colonne droite : Coordonnées & WhatsApp (4 colonnes) -->
            <aside class="lg:col-span-4 space-y-6">
                <div class="bg-white rounded-2xl p-6 sm:p-8 border border-stone-200/80 shadow-sm space-y-6">
                    <div>
                        <span class="text-amber-700 font-semibold text-xs uppercase tracking-wider">
                            <?= $e($isEn ? 'Direct contact' : 'Nous joindre directement') ?>
                        </span>
                        <h2 class="mt-1 text-2xl font-serif font-bold text-stone-900">
                            VELYS Travel
                        </h2>
                        <p class="mt-2 text-sm text-stone-600 leading-relaxed">
                            <?= $e(
                                $isEn
                                ? 'Prefer a quick chat before filling out the form? Write to us on WhatsApp or by email.'
                                : 'Vous préférez échanger rapidement avant de remplir le formulaire ? Écrivez-nous sur WhatsApp ou par e-mail.'
                            ) ?>
                        </p>
                    </div>

                    <!-- Bouton WhatsApp -->
                    <a href="https://wa.me/00000000000" target="_blank" rel="noopener noreferrer"
                        class="w-full inline-flex items-center justify-center gap-2.5 px-5 py-3.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold transition shadow-sm">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824z" />
                        </svg>
                        <span><?= $e($isEn ? 'Chat on WhatsApp' : 'Discuter sur WhatsApp') ?></span>
                    </a>

                    <!-- Coordonnées à compléter avec les infos du client -->
                    <ul class="space-y-4 pt-2 border-t border-stone-100 text-sm text-stone-700">
                        <li class="flex items-start gap-3">
                            <span class="font-semibold text-stone-900 min-w-[90px]">
                                <?= $e($isEn ? 'Phone:' : 'Téléphone :') ?>
                            </span>
                            <span>[À compléter]</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="font-semibold text-stone-900 min-w-[90px]">
                                <?= $e($isEn ? 'Email:' : 'E-mail :') ?>
                            </span>
                            <span>[À compléter]</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="font-semibold text-stone-900 min-w-[90px]">
                                <?= $e($isEn ? 'Address:' : 'Adresse :') ?>
                            </span>
                            <span>[À compléter]</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="font-semibold text-stone-900 min-w-[90px]">
                                <?= $e($isEn ? 'Hours:' : 'Horaires :') ?>
                            </span>
                            <span>[À compléter]</span>
                        </li>
                    </ul>
                </div>

                <!-- Encart réassurance -->
                <div class="bg-stone-900 text-white rounded-2xl p-6 sm:p-8">
                    <h3 class="font-serif font-bold text-lg text-amber-300 mb-3">
                        <?= $e($isEn ? 'How does it work?' : 'Comment ça se passe ?') ?>
                    </h3>
                    <ul class="space-y-2.5 text-sm text-stone-300">
                        <li>&bull; <?= $e($isEn ? '100% tailor-made trips' : 'Voyages 100 % sur mesure') ?></li>
                        <li>&bull;
                            <?= $e($isEn ? 'A dedicated advisor before, during & after' : 'Un conseiller dédié, avant, pendant et après') ?>
                        </li>
                        <li>&bull; <?= $e($isEn ? 'Reply within 48 hours' : 'Une réponse sous 48 h') ?></li>
                    </ul>
                </div>
            </aside>

        </div>
    </div>
</section>