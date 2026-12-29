<?php

namespace app\controllers;

use app\models\Admin;
use flight\Engine;
use app\middlewares\AuthMiddleware;
use app\models\TentativeConnexion;

class AuthController
{
    public function __construct(private Engine $app) {}

    public function afficherConnexion(): void
    {
        $this->app->render('admin/auth/login');
    }

    public function connecter(): void
    {
        $data = $this->app->request()->data;
        $token = (string) ($data['csrf_token'] ?? '');
        $email = trim((string) ($data['email'] ?? ''));
        $motDePasse = (string) ($data['mot_de_passe'] ?? '');

        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            $erreur = 'Session expirée, rechargez la page.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || $motDePasse === '') {
            $erreur = 'Identifiants incorrects.';
        } else {
            $adminModel = new Admin($this->app->db());
            $tentativeModel = new TentativeConnexion($this->app->db());
            $ip = $this->app->request()->ip;

            if ($tentativeModel->estBloque($email, $ip)) {
                $erreur = 'Trop de tentatives. Réessayez dans 15 minutes.';
            } else {
                $admin = $adminModel->verifier($email, $motDePasse);

                if ($admin) {
                    $tentativeModel->effacer($email, $ip);
                    session_regenerate_id(true);
                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['derniere_activite'] = time();
                    $this->app->redirect('/admin/tableau-de-bord');
                    return;
                }

                $tentativeModel->enregistrerEchec($email, $ip);
                $erreur = 'Identifiants incorrects.';
            }
        }

        $this->app->render('admin/auth/login', ['erreur' => $erreur]);
    }

    public function deconnecter(): void
    {
        $token = (string) ($this->app->request()->data['csrf_token'] ?? '');

        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            $this->app->redirect('/admin/tableau-de-bord');
            return;
        }

        $_SESSION = [];
        session_destroy();
        $this->app->redirect('/admin/login');
    }
}
