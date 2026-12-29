<?php

use app\controllers\AuthController;
use app\controllers\TemoignageController;
use app\middlewares\AuthMiddleware;
use app\middlewares\SecurityHeadersMiddleware;
use flight\net\Router;

$router->group('/admin', function (Router $router) use ($app) {

    $authController = new AuthController($app);
    $temoignages = new TemoignageController($app);

    $router->get('/login', [$authController, 'afficherConnexion']);
    $router->post('/login', [$authController, 'connecter']);

    $router->group('', function (Router $router) use ($app, $authController, $temoignages) {

        $router->get('/', function () use ($app) {
            $app->redirect('/admin/tableau-de-bord');
        });
        $router->get('/temoignages', [$temoignages, 'lister']);
        $router->get('/temoignages/ajouter', [$temoignages, 'ajouter']);
        $router->post('/temoignages', [$temoignages, 'enregistrer']);
        $router->get('/temoignages/modifier/@id:[0-9]+', [$temoignages, 'modifier']);
        $router->post('/temoignages/modifier/@id:[0-9]+', [$temoignages, 'enregistrer']);
        $router->post('/temoignages/supprimer/@id:[0-9]+', [$temoignages, 'supprimer']);
        $router->post('/temoignages/publier/@id:[0-9]+', [$temoignages, 'publier']);
        $router->post('/temoignages/depublier/@id:[0-9]+', [$temoignages, 'depublier']);

        $router->get('/tableau-de-bord', function () use ($app) {
            $app->render('admin/dashboard/index');
        });

        $router->get('/abonnes', function () use ($app) {
            (new \app\controllers\NewsletterController($app))->lister();
        });

        $router->post('/logout', [$authController, 'deconnecter']);

    }, [AuthMiddleware::class]);
}, [SecurityHeadersMiddleware::class]);
