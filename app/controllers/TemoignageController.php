<?php

namespace app\controllers;

use app\models\Temoignage;
use flight\Engine;

class TemoignageController
{
    public function __construct(private Engine $app)
    {
    }

    public function lister(): void
    {
        $message = $_SESSION['message'] ?? null;
        unset($_SESSION['message']);

        $this->app->render('admin/temoignages/liste', [
            'temoignages' => $this->modele()->tous(),
            'message' => $message,
        ]);
    }

    public function ajouter(): void
    {
        $this->formulaire([], '/admin/temoignages');
    }

    public function modifier(string $id): void
    {
        $id = (int) $id;
        $temoignage = $this->modele()->trouver($id);
        if (!$temoignage) {
            $this->retour('Témoignage introuvable.');
            return;
        }
        $this->formulaire($temoignage, "/admin/temoignages/modifier/$id");
    }


    public function enregistrer(?string $id = null): void
    {
        if (!$this->csrfValide()) {
            return;
        }
        $id = $id !== null ? (int) $id : null;

        $post = $this->app->request()->data;
        $d = [];
        foreach (['prenom', 'type_voyage', 'texte', 'texte_en'] as $champ) {
            $d[$champ] = trim((string) ($post[$champ] ?? ''));
        }
        $d['accord_client'] = !empty($post['accord_client']);

        if ($d['prenom'] === '' || $d['texte'] === '') {
            $action = $id ? "/admin/temoignages/modifier/$id" : '/admin/temoignages';
            $this->formulaire($d, $action, 'Le prénom et le texte en français sont obligatoires.');
            return;
        }

        $id ? $this->modele()->modifier($id, $d) : $this->modele()->creer($d);
        $this->retour('Témoignage enregistré.');
    }


    public function publier(string $id): void
    {
        if ($this->csrfValide()) {
            $this->retour($this->modele()->changerVisibilite((int) $id, true)
                ? 'Témoignage publié.'
                : "Publication impossible sans l'accord du client.");
        }
    }

    public function depublier(string $id): void
    {
        if ($this->csrfValide()) {
            $this->modele()->changerVisibilite((int) $id, false);
            $this->retour('Témoignage dépublié.');
        }
    }

    public function supprimer(string $id): void
    {
        if ($this->csrfValide()) {
            $this->modele()->supprimer((int) $id);
            $this->retour('Témoignage supprimé.');
        }
    }

    private function modele(): Temoignage
    {
        return new Temoignage($this->app->db());
    }

    private function formulaire(array $temoignage, string $action, ?string $erreur = null): void
    {
        $this->app->render('admin/temoignages/formulaire', compact('temoignage', 'action', 'erreur'));
    }

    private function csrfValide(): bool
    {
        $token = (string) ($this->app->request()->data['csrf_token'] ?? '');
        if (hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            return true;
        }
        $this->retour('Session expirée, recommencez.');
        return false;
    }

    private function retour(string $message): void
    {
        $_SESSION['message'] = $message;
        $this->app->redirect('/admin/temoignages');
    }
}
