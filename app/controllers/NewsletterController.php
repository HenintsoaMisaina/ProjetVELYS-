<?php

namespace app\controllers;

use app\models\NewsletterAbonne;
use flight\Engine;

class NewsletterController
{
    public function __construct(private Engine $app)
    {
    }

    public function lister(): void
    {
        $this->app->render('admin/abonnes/index', [
            'abonnes' => (new NewsletterAbonne($this->app->db()))->tous(),
        ]);
    }

    public function inscrire(string $langue): void
    {
        $data = $this->app->request()->data;
        $token = (string) ($data['csrf_token'] ?? '');
        $email = mb_strtolower(trim((string) ($data['email'] ?? '')));
        $en = $langue === 'en';

        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            $this->retour($langue, false, $en ? 'Session expired, please try again.' : 'Session expirée, veuillez réessayer.');
            return;
        }

        if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->retour($langue, false, $en ? 'Invalid email address.' : 'Adresse e-mail invalide.');
            return;
        }

        (new NewsletterAbonne($this->app->db()))->inscrire($email, $langue);

        $this->retour($langue, true, $en ? 'Thank you, you are subscribed!' : 'Merci, votre inscription est enregistrée !');
    }

    private function retour(string $langue, bool $ok, string $message): void
    {
        $_SESSION['newsletter_flash'] = ['ok' => $ok, 'message' => $message];

        // Retour sur la page d'origine, uniquement si c'est une page du site
        $page = (string) parse_url($_SERVER['HTTP_REFERER'] ?? '', PHP_URL_PATH);
        if (!preg_match('#^/(fr|en)(/[a-z-]+)?$#', $page)) {
            $page = "/$langue";
        }

        $this->app->redirect($page . '#newsletter');
    }


}