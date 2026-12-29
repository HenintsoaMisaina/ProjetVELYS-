<?php

use app\controllers\AuthController;
use app\middlewares\AuthMiddleware;
use app\middlewares\SecurityHeadersMiddleware;
use flight\net\Router;

$router->group('/admin', function (Router $router) use ($app) {

    $authController = new AuthController($app);

    $router->get('/login', [$authController, 'afficherConnexion']);
    $router->post('/login', [$authController, 'connecter']);

	$router->group('', function (Router $router) use ($app, $authController) {

        $router->get('/tableau-de-bord', function () use ($app) {
            $app->render('admin/dashboard/index');
        });
        $router->post('/logout', [$authController, 'deconnecter']);

    }, [AuthMiddleware::class]);
}, [SecurityHeadersMiddleware::class]);
