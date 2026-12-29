<?php

use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

/**
 * @var Router $router
 * @var Engine $app
 */

$router->group('', function (Router $router) use ($app, $config) {

	$pages = [
		['fr' => '/fr', 'en' => '/en', 'view' => 'home/index'],
		['fr' => '/fr/a-propos', 'en' => '/en/about', 'view' => 'about/index'],
		['fr' => '/fr/services', 'en' => '/en/services', 'view' => 'services/index'],
		['fr' => '/fr/comment-ca-marche', 'en' => '/en/how-it-works', 'view' => 'process/index'],
		['fr' => '/fr/faq', 'en' => '/en/faq', 'view' => 'faq/index'],
		['fr' => '/fr/contact', 'en' => '/en/contact', 'view' => 'contact/index'],
		['fr' => '/fr/voyages', 'en' => '/en/travels', 'view' => 'travels/index'],
		['fr' => '/fr/pourquoi-velys', 'en' => '/en/why-velys', 'view' => 'why-velys/index'],
	];
	$page = function (string $view, string $locale, array $data = []) use ($app, $pages) {
		$t = [];
		foreach (glob(__DIR__ . "/../lang/$locale/*.php") as $fichier) {
			$t += require $fichier;
		}

		$cle = dirname($view);

		$data += [
			'pageTitle' => $t["seo.$cle.title"] ?? null,
			'metaDesc' => $t["seo.$cle.description"] ?? null,
		];

		foreach ($pages as $p) {
			$data['url'][dirname($p['view'])] = $p[$locale];
		}

		$data += ['locale' => $locale, 'lang' => $locale, 't' => $t];
		if ($view === 'home/index') {
			$data['temoignages'] = (new \app\controllers\HomeController($app))->temoignagesPublies();
		}
		$app->render($view, $data, 'content');
		$app->render('layout/main', $data);
	};

	$router->get('/sitemap.xml', function () use ($app, $pages) {
		$base = rtrim((string) $app->get('site.url'), '/');

		$xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
		$xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
		foreach ($pages as $p) {
			foreach (['fr', 'en'] as $locale) {
				$xml .= '  <url><loc>' . htmlspecialchars($base . $p[$locale]) . "</loc></url>\n";
			}
		}
		$xml .= '</urlset>';

		$app->response()->header('Content-Type', 'application/xml; charset=UTF-8')->write($xml);
	});

	$router->get('/robots.txt', function () use ($app) {
		$base = rtrim((string) $app->get('site.url'), '/');

		$app->response()->header('Content-Type', 'text/plain; charset=UTF-8')
			->write("User-agent: *\nAllow: /\n\nSitemap: $base/sitemap.xml\n");
	});

	$router->get('/', function () use ($app) {
		$app->redirect('/fr');
	});

	$app->map('notFound', function () use ($app) {
		$locale = preg_match('#^/en(/|$)#', $app->request()->url) ? 'en' : 'fr';
		$t = require __DIR__ . "/../lang/$locale/errors.php";

		$html = $app->view()->fetch('errors/404', ['locale' => $locale, 't' => $t]);
		$app->response()->clearBody()->status(404)->write($html)->send();
	});

	foreach ($pages as $p) {
		foreach (['fr', 'en'] as $locale) {
			$router->get($p[$locale], function () use ($p, $locale, $page) {
				$page($p['view'], $locale);
			});
		}
	}

	$handleContactPost = function (string $locale) use ($app, $page, $config) {
		$req = $app->request();
		$data = $req->data->getData();
		$errors = [];

		// 1. Anti-spam honeypot
		if (!empty($data['website'] ?? '')) {
			$page('contact/index', $locale, ['submitted' => true]);
			return;
		}

		// 2. Vérification CSRF (adaptez selon la clé stockée en session)
		$sessionToken = $_SESSION['csrf_token'] ?? '';
		$submittedToken = (string) ($data['csrf_token'] ?? '');

		if ($sessionToken === '' || !hash_equals($sessionToken, $submittedToken)) {
			$errors[] = $locale === 'en' ? 'Invalid security token.' : 'Jeton de sécurité invalide.';
		}

		// 3. Validation minimale des champs obligatoires de la vue
		$nom = trim((string) ($data['nom_complet'] ?? ''));
		$email = trim((string) ($data['email'] ?? ''));
		$telephone = trim((string) ($data['telephone'] ?? ''));
		$typeVoyage = trim((string) ($data['type_voyage'] ?? ''));
		$nbAdultes = (int) ($data['nb_adultes'] ?? 0);
		$nbEnfants = (int) ($data['nb_enfants'] ?? 0);

		if ($nom === '') {
			$errors[] = $locale === 'en' ? 'Full name is required.' : 'Le nom complet est obligatoire.';
		}
		if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
			$errors[] = $locale === 'en' ? 'Valid email is required.' : 'Une adresse e-mail valide est obligatoire.';
		}
		if ($telephone === '') {
			$errors[] = $locale === 'en' ? 'Phone / WhatsApp is required.' : 'Le téléphone / WhatsApp est obligatoire.';
		}
		if ($typeVoyage === '') {
			$errors[] = $locale === 'en' ? 'Trip type is required.' : 'Le type de voyage est obligatoire.';
		}
		if ($nbAdultes < 1) {
			$errors[] = $locale === 'en' ? 'At least one adult is required.' : 'Au moins un adulte est requis.';
		}
		if ($nbEnfants < 0) {
			$errors[] = $locale === 'en' ? 'Invalid children count.' : 'Nombre d’enfants invalide.';
		}

		if (!empty($errors)) {
			$page('contact/index', $locale, [
				'old' => $data,
				'errors' => $errors,
				'submitted' => false,
			]);
			return;
		}

		// 4. Envoi des e-mails dans la langue de la demande
		$t = [];
		foreach (glob(__DIR__ . "/../lang/$locale/*.php") as $fichier) {
			$t += require $fichier;
		}

		$mailer = new \app\services\MailService($config['mail'], $app->view());

		if (!$mailer->envoyerDevis($data, $t)) {
			$page('contact/index', $locale, [
				'old' => $data,
				'errors' => [
					$locale === 'en'
						? 'Your request could not be sent. Please try again or contact us on WhatsApp.'
						: 'Votre demande n’a pas pu être envoyée. Réessayez ou écrivez-nous sur WhatsApp.'
				],
			]);
			return;
		}

		$page('contact/index', $locale, ['submitted' => true]);
	};

	$router->post('/fr/contact', function () use ($handleContactPost) {
		$handleContactPost('fr');
	});

	$router->post('/en/contact', function () use ($handleContactPost) {
		$handleContactPost('en');
	});

	$newsletter = new \app\controllers\NewsletterController($app);

	$router->post('/fr/newsletter', function () use ($newsletter) {
		$newsletter->inscrire('fr');
	});
	$router->post('/en/newsletter', function () use ($newsletter) {
		$newsletter->inscrire('en');
	});
}, [SecurityHeadersMiddleware::class]);
