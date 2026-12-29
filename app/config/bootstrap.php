<?php

/**
 * This is the bootstrap file.
 * Its job is to make sure that all required services,
 * plugins, connections, etc. are loaded and ready to go
 * for every request made to the application.
 */

$ds = DIRECTORY_SEPARATOR;

// 1. Charger l'autoloader de Composer
require __DIR__ . $ds . '..' . $ds . '..' . $ds . 'vendor' . $ds . 'autoload.php';

// 2. Charger les variables d'environnement depuis .env.local
$rootPath = dirname(__DIR__, 2);

$dotenv = Dotenv\Dotenv::createImmutable($rootPath, '.env.local');
$dotenv->safeLoad();

// 3. Vérifier que le fichier de configuration existe
if (file_exists(__DIR__ . $ds . 'config.php') === false) {
	Flight::halt(
		500,
		'Config file not found. Please create a config.php file in the app/config directory to get started.'
	);
}

// 4. Initialiser Flight
$app = Flight::app();

// 5. Charger le fichier de configuration
$config = require __DIR__ . $ds . 'config.php';

// 6. Charger les services
require __DIR__ . $ds . 'services.php';

// 7. Initialiser le routeur
$router = $app->router();

// 8. Charger les routes
require __DIR__ . $ds . 'routes.php';
require __DIR__ . $ds . 'routes_admin.php';

// 9. Démarrer l'application
$app->start();
