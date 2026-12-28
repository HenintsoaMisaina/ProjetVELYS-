<?php

namespace app\services;

use flight\template\View;
use PHPMailer\PHPMailer\PHPMailer;

class MailService
{
    public function __construct(private array $config, private View $view) {}

    public function envoyerDevis(array $data, array $t): bool
    {
        $nom   = mb_substr(trim((string) ($data['nom_complet'] ?? '')), 0, 100);
        $email = trim((string) ($data['email'] ?? ''));

        // 1. Notification à l'agence : si elle échoue, la demande est perdue
        try {
            $mail = $this->nouveauMail();
            $mail->addAddress($this->config['agence']);
            $mail->addReplyTo($email, $nom);
            $mail->Subject = sprintf($t['mail.agence.subject'], $nom);
            $mail->Body    = $this->view->fetch('emails/new-quote-notification', [
                't'      => $t,
                'lignes' => $this->lignes($data, $t),
            ]);
            $mail->send();
        } catch (\Exception $e) {
            error_log('Mail agence : ' . $e->getMessage());
            return false;
        }

        // 2. Accusé de réception : un échec ici ne bloque pas la demande
        if (!empty($this->config['send_confirmation'])) {
            try {
                $mail = $this->nouveauMail();
                $mail->addAddress($email, $nom);
                $mail->Subject = $t['mail.client.subject'];
                $mail->Body    = $this->view->fetch('emails/quote-confirmation', [
                    't'   => $t,
                    'nom' => $nom,
                ]);
                $mail->send();
            } catch (\Exception $e) {
                error_log('Mail client : ' . $e->getMessage());
            }
        }

        return true;
    }

    private function nouveauMail(): PHPMailer
    {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = $this->config['host'];
        $mail->Port       = $this->config['port'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $this->config['user'];
        $mail->Password   = $this->config['password'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Timeout    = 10;
        $mail->CharSet    = 'UTF-8';
        $mail->setFrom($this->config['user'], $this->config['from_name']);
        $mail->isHTML(true);

        return $mail;
    }

    // Construit le tableau « libellé => valeur » de la demande
    private function lignes(array $data, array $t): array
    {
        $champs = [
            'nom_complet' => 'name', 'email' => 'email', 'telephone' => 'phone',
            'type_voyage' => 'type', 'destination' => 'destination',
            'date_depart' => 'departure', 'date_retour' => 'return',
            'periode_souhaitee' => 'period', 'nb_adultes' => 'adults',
            'nb_enfants' => 'children', 'budget' => 'budget',
            'services' => 'services', 'message' => 'message', 'source' => 'source',
        ];
        // Champs qui envoient un code à traduire
        $listes = [
            'type_voyage' => 'contact.trip_types', 'budget' => 'contact.budgets',
            'services' => 'contact.services', 'source' => 'contact.sources',
        ];

        $lignes = [];
        foreach ($champs as $champ => $cle) {
            $valeurs = array_filter((array) ($data[$champ] ?? []), 'is_scalar');
            if (isset($listes[$champ])) {
                $options = $t[$listes[$champ]];
                $valeurs = array_map(fn($v) => $options[$v] ?? $v, $valeurs);
            }
            $texte = trim(implode(', ', $valeurs));
            if ($texte !== '') {
                $lignes[$t["contact.{$cle}_label"]] = $texte;
            }
        }

        return $lignes;
    }
}