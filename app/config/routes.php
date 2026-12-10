<?php

use app\middlewares\SecurityHeadersMiddleware;
use app\controllers\WhyVelysController;
use app\controllers\TravelController;
use flight\Engine;
use flight\net\Router;

/**
 * @var Router $router
 * @var Engine $app
 */

$router->group('', function (Router $router) use ($app) {

	// Rend la vue dans $content, puis l'affiche dans le layout
	$page = function (string $view, string $locale, array $data = []) use ($app) {
		$t = [];
		foreach (glob(__DIR__ . "/../lang/$locale/*.php") as $fichier) {
			$t += require $fichier;
		}

		$data += ['locale' => $locale, 'lang' => $locale, 't' => $t];
		$app->render($view, $data, 'content');
		$app->render('layout/main', $data);
	};

	// La racine redirige vers la langue par défaut
	$router->get('/', function () use ($app) {
		$app->redirect('/fr');
	});

	// Une entrée par page : URL FR, URL EN, et vue ou contrôleur
	$pages = [
		['fr' => '/fr',                  'en' => '/en',               'view' => 'home/index'],
		['fr' => '/fr/a-propos',         'en' => '/en/about',         'view' => 'about/index'],
		['fr' => '/fr/services',         'en' => '/en/services',      'view' => 'services/index'],
		['fr' => '/fr/comment-ca-marche', 'en' => '/en/how-it-works',  'view' => 'process/index'],
		['fr' => '/fr/faq',              'en' => '/en/faq',           'view' => 'faq/index'],
		['fr' => '/fr/contact',          'en' => '/en/contact',       'view' => 'contact/index'],
		['fr' => '/fr/voyages',          'en' => '/en/travels',       'controller' => TravelController::class],
		['fr' => '/fr/pourquoi-velys',   'en' => '/en/why-velys',     'controller' => WhyVelysController::class],
	];

	foreach ($pages as $p) {
		foreach (['fr', 'en'] as $locale) {
			$router->get($p[$locale], function () use ($p, $locale, $page) {
				if (isset($p['controller'])) {
					(new $p['controller']())->index($locale);
				} else {
					$page($p['view'], $locale);
				}
			});
		}
	}
}, [SecurityHeadersMiddleware::class]);
