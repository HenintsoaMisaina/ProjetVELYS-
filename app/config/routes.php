<?php

use app\controllers\ApiExampleController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router 
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function (Router $router) use ($app) {

	$router->get('/', function () use ($app) {
		$app->render('home/index', ['message' => 'Welcome to VelysProject!']);
	});

	$router->get('/services', function () use ($app) {
		$app->render('services/index');
	});

	$router->get('/process', function () use ($app) {
		$app->render('process/index');
	});

	$router->get('/faq', function () use ($app) {
		$app->render('faq/index');
	});

	$router->get('/about', function () use ($app) {
		$app->render('about/index', [
			'locale' => 'fr'
		]);
	});

}, [SecurityHeadersMiddleware::class]);