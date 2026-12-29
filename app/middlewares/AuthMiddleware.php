<?php

namespace app\middlewares;

use flight\Engine;

class AuthMiddleware
{
    public function __construct(private Engine $app)
    {
    }

    public function before(array $params): void
    {
        $inactif = time() - ($_SESSION['derniere_activite'] ?? 0);

        if (empty($_SESSION['admin_id']) || $inactif > 1800) {
            unset($_SESSION['admin_id'], $_SESSION['derniere_activite']);
            $this->app->redirect('/admin/login');
            exit;
        }

        $_SESSION['derniere_activite'] = time();
        $this->app->response()->header('Cache-Control', 'no-store');
    }

}