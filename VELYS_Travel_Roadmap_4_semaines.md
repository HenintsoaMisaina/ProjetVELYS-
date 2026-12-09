# VELYS Travel — Roadmap de développement
## Plan détaillé de réalisation sur 4 semaines

**Projet :** site vitrine bilingue et espace de gestion des témoignages  
**Équipe :** 2 développeurs  
**Technologies :** PHP, FlightPHP, PostgreSQL, Tailwind CSS, JavaScript, GitHub  
**Langues :** français et anglais  
**Base de données de développement :** PostgreSQL distante partagée (Neon envisagé)  
**Hébergement et nom de domaine :** fournis et payés directement par le client

---

## 1. Objectif du projet

Livrer en quatre semaines un site web professionnel, responsive et bilingue pour VELYS Travel. Le site présente l'agence, ses services et son approche, et permet aux visiteurs de demander un devis.

La V1 inclut également un **mini-espace administrateur sécurisé**, limité à la gestion des témoignages clients. L'agence pourra ajouter, modifier, supprimer, publier et dépublier des témoignages sans intervention des développeurs.

Le ton éditorial doit rester chaleureux, évocateur et rassurant, en s'adressant aux visiteurs avec « vous ».

Signature de marque : **« More than a trip, an experience. »**

### 1.1 Pages publiques

1. Accueil
2. À propos — Notre philosophie
3. Nos services
4. Des voyages à votre image
5. Comment ça marche
6. Pourquoi VELYS
7. FAQ
8. Contact — Demande de devis

### 1.2 Fonctionnalités V1

- Site responsive : mobile, tablette et ordinateur.
- Versions française et anglaise.
- Navigation entre les huit pages.
- Formulaire de demande de devis enregistré dans PostgreSQL.
- Notifications e-mail à l'agence et, si validé, accusé de réception au visiteur.
- Bouton WhatsApp avec coordonnées fournies par le client.
- Newsletter si le service d'envoi et les modalités sont confirmés.
- SEO de base : titres, descriptions, URLs propres et balises `hreflang`.
- Pages d'erreur et retours de formulaire clairs.
- Validation côté serveur et protection des formulaires.
- Connexion et déconnexion administrateur.
- Espace privé de gestion des témoignages : liste, ajout, modification, suppression, publication et dépublication.
- Vérification de l'autorisation du client avant toute publication d'un témoignage.

### 1.3 Hors périmètre V1 — phase ultérieure

- Gestion dynamique des destinations, voyages, services et FAQ.
- Gestion des départs de groupe et des disponibilités.
- Comptes clients.
- Réservation et paiement en ligne.
- Gestion complète des réservations.
- Plusieurs rôles administrateurs et permissions avancées.
- Tableau de bord analytique avancé.

**Règle de périmètre :** à partir de la fin du jour 15, aucune nouvelle fonctionnalité ne doit être ajoutée, sauf correction indispensable. La dernière semaine est réservée à la stabilisation, aux tests, à la validation et à la livraison.

---

## 2. Architecture technique

### 2.1 Vue d'ensemble

```text
Visiteur / Administrateur
          |
          v
     Navigateur web
          |
          v
   public/index.php
          |
          v
      FlightPHP
          |
          v
        Routes
          |
          +-------------------------------+
          |                               |
          v                               v
 Contrôleurs publics              Contrôleurs admin
          |                               |
          v                               v
 Services / validation             Authentification
          |                         + middleware admin
          |                               |
          +---------------+---------------+
                          |
                          v
                        Models
                          |
                          v
                     PDO / PostgreSQL
                          |
                          v
                Base distante de développement
```

Les vues publiques et les vues d'administration utilisent des layouts distincts. Les pages d'administration ne doivent jamais être accessibles sans authentification.

### 2.2 Arborescence recommandée

```text
VELYS-Travel/
│
├── app/
│   ├── config/
│   │   ├── bootstrap.php
│   │   ├── config.php
│   │   ├── database.php
│   │   └── routes.php
│   │
│   ├── controllers/
│   │   ├── HomeController.php
│   │   ├── AboutController.php
│   │   ├── ServiceController.php
│   │   ├── TravelController.php
│   │   ├── ProcessController.php
│   │   ├── WhyVelysController.php
│   │   ├── FaqController.php
│   │   ├── ContactController.php
│   │   ├── QuoteController.php
│   │   ├── NewsletterController.php
│   │   ├── AuthController.php
│   │   ├── AdminController.php
│   │   └── TestimonialController.php
│   │
│   ├── middlewares/
│   │   ├── LocaleMiddleware.php
│   │   ├── CsrfMiddleware.php
│   │   ├── SecurityHeadersMiddleware.php
│   │   └── AuthMiddleware.php
│   │
│   ├── models/
│   │   ├── Quote.php
│   │   ├── Newsletter.php
│   │   ├── Admin.php
│   │   └── Testimonial.php
│   │
│   ├── services/
│   │   ├── Database.php
│   │   ├── MailService.php
│   │   ├── TranslationService.php
│   │   ├── ValidationService.php
│   │   └── AuthService.php
│   │
│   └── views/
│       ├── layouts/
│       │   └── main.php
│       ├── partials/
│       │   ├── navbar.php
│       │   ├── footer.php
│       │   ├── whatsapp-button.php
│       │   ├── newsletter.php
│       │   ├── language-switcher.php
│       │   └── flash-message.php
│       │
│       ├── home/index.php
│       ├── about/index.php
│       ├── services/index.php
│       ├── travels/index.php
│       ├── process/index.php
│       ├── why-velys/index.php
│       ├── faq/index.php
│       ├── contact/index.php
│       │
│       ├── admin/
│       │   ├── layouts/
│       │   │   └── admin.php
│       │   ├── auth/
│       │   │   └── login.php
│       │   ├── dashboard/
│       │   │   └── index.php
│       │   └── testimonials/
│       │       ├── index.php
│       │       ├── create.php
│       │       └── edit.php
│       │
│       ├── errors/
│       │   ├── 404.php
│       │   └── 500.php
│       └── emails/
│           ├── quote-confirmation.php
│           └── new-quote-notification.php
│
├── resources/
│   ├── css/input.css
│   ├── js/
│   │   ├── app.js
│   │   ├── navigation.js
│   │   ├── animations.js
│   │   ├── faq.js
│   │   └── quote-form.js
│   ├── lang/
│   │   ├── fr.php
│   │   └── en.php
│   └── images/
│       ├── hero/
│       ├── destinations/
│       ├── services/
│       └── team/
│
├── public/
│   ├── index.php
│   ├── .htaccess
│   └── assets/
│       ├── css/app.css
│       ├── js/
│       ├── images/
│       └── fonts/
│
├── database/
│   ├── migrations/
│   │   ├── 001_create_services.sql
│   │   ├── 002_create_budget_tranches.sql
│   │   ├── 003_create_demandes_devis.sql
│   │   ├── 004_create_demande_services.sql
│   │   ├── 005_create_newsletter_abonnes.sql
│   │   ├── 006_create_admins.sql
│   │   ├── 007_create_temoignages.sql
│   │   └── 008_add_bilingual_support.sql
│   ├── seeds/
│   │   ├── 001_services.sql
│   │   └── 002_budget_tranches.sql
│   └── v2/
│       ├── 001_create_destinations.sql
│       ├── 002_create_voyages.sql
│       ├── 003_create_departs_groupe.sql
│       └── 004_create_faq.sql
│
├── storage/
│   └── logs/
│
├── .env
├── .env.example
├── .gitignore
├── composer.json
├── package.json
├── package-lock.json
└── README.md
```

Cette arborescence est une cible : créez les fichiers au moment où les fonctionnalités correspondantes sont développées, plutôt que de laisser de nombreux fichiers vides.

### 2.3 Rôle des principaux dossiers

| Dossier | Responsabilité |
|---|---|
| `app/config` | Configuration et initialisation de l'application |
| `controllers` | Réception des requêtes et orchestration des traitements |
| `models` | Accès aux données PostgreSQL |
| `services` | Connexion, e-mail, traduction, validation et authentification |
| `middlewares` | Contrôles transversaux, notamment langue, CSRF et authentification |
| `views` | Templates PHP publics et administrateur |
| `resources` | Sources CSS, JavaScript, traductions et images |
| `public` | Seul dossier exposé directement au web |
| `database/migrations` | Historique versionné des changements SQL |
| `database/seeds` | Données initiales de référence |
| `storage` | Journaux non publics |

**Important :** le serveur web doit pointer vers `public/`, pas vers la racine du projet. Les fichiers `.env`, `app/`, `database/` et `storage/` ne doivent pas être accessibles depuis le navigateur.

---

## 3. Routes et navigation

### 3.1 Routes publiques bilingues

| Page | Français | Anglais |
|---|---|---|
| Accueil | `/fr` | `/en` |
| À propos | `/fr/a-propos` | `/en/about` |
| Services | `/fr/services` | `/en/services` |
| Voyages | `/fr/voyages` | `/en/travels` |
| Comment ça marche | `/fr/comment-ca-marche` | `/en/how-it-works` |
| Pourquoi VELYS | `/fr/pourquoi-velys` | `/en/why-velys` |
| FAQ | `/fr/faq` | `/en/faq` |
| Contact | `/fr/contact` | `/en/contact` |

Les deux langues utilisent les mêmes templates. Les textes sont stockés dans `resources/lang/fr.php` et `resources/lang/en.php`, puis appelés via un service ou une fonction de traduction commune (par exemple `__()`).

Le sélecteur de langue doit, autant que possible, envoyer le visiteur vers l'équivalent de la page courante dans l'autre langue.

### 3.2 Routes d'administration

Toutes les routes d'administration, sauf la connexion, doivent être protégées par le middleware d'authentification.

| Méthode | URL | Fonction |
|---|---|---|
| GET | `/admin/login` | Afficher la connexion |
| POST | `/admin/login` | Traiter l'authentification |
| POST | `/admin/logout` | Déconnexion |
| GET | `/admin` | Tableau de bord minimal |
| GET | `/admin/temoignages` | Lister les témoignages |
| GET | `/admin/temoignages/ajouter` | Formulaire d'ajout |
| POST | `/admin/temoignages` | Enregistrer un témoignage |
| GET | `/admin/temoignages/modifier/@id` | Formulaire de modification |
| POST | `/admin/temoignages/modifier/@id` | Enregistrer les modifications |
| POST | `/admin/temoignages/supprimer/@id` | Supprimer un témoignage |
| POST | `/admin/temoignages/publier/@id` | Publier un témoignage |
| POST | `/admin/temoignages/depublier/@id` | Dépublier un témoignage |

Les actions qui modifient les données doivent utiliser POST, être protégées par CSRF et vérifier les droits de l'administrateur.

---

## 4. Base de données PostgreSQL

### 4.1 Organisation de la base partagée

Pendant le développement, les deux développeurs peuvent se connecter à une même base PostgreSQL distante (par exemple un projet Neon).

```text
Développeur 1 ─────┐
                   ├────> PostgreSQL distant : velys_dev
Développeur 2 ─────┘
```

Les données sont partagées immédiatement. Une insertion ou une suppression faite par l'un est visible par l'autre. Il faut donc se coordonner avant les migrations et les opérations destructrices.

Chaque développeur conserve son propre `.env` local. Les secrets ne sont jamais committés sur GitHub.

Exemple indicatif :

```env
DB_HOST=your-neon-host
DB_PORT=5432
DB_DATABASE=velys_dev
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
DB_SSLMODE=require
```

Copiez les paramètres exacts depuis le fournisseur PostgreSQL. Utilisez SSL et limitez les accès réseau si le fournisseur le permet.

### 4.2 Tables V1

| Table | Rôle |
|---|---|
| `services` | Les services proposés et leurs libellés FR/EN |
| `budget_tranches` | Les tranches de budget et leurs libellés FR/EN |
| `demandes_devis` | Les demandes envoyées depuis le formulaire |
| `demande_services` | Relation plusieurs-à-plusieurs entre demandes et services |
| `newsletter_abonnes` | Les inscriptions à la newsletter, si elle est retenue |
| `admins` | Comptes autorisés à accéder à l'administration |
| `temoignages` | Témoignages gérés depuis le mini-back-office |

### 4.3 Principes de conception à respecter

- Ajouter une colonne de langue (`fr` ou `en`) aux demandes de devis.
- Prévoir des libellés français et anglais pour les services et les tranches de budget.
- Pour les dates, privilégier `date_depart` et `date_retour` de type `DATE`, avec une colonne `periode_souhaitee` pour les indications libres comme « été 2027 ».
- Les témoignages ne sont visibles publiquement que si l'accord de publication est confirmé et que `visible = TRUE`.
- Le mot de passe administrateur est stocké uniquement sous forme de hash produit par `password_hash()` en PHP.
- Les e-mails doivent être validés côté serveur.
- Les clés étrangères doivent être définies avec des règles de suppression cohérentes.

### 4.4 Exemple de structure des tables administrateur et témoignages

```sql
CREATE TABLE admins (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    nom VARCHAR(150),
    actif BOOLEAN NOT NULL DEFAULT TRUE,
    cree_le TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE UNIQUE INDEX uq_admins_email
ON admins (LOWER(email));


CREATE TABLE temoignages (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    admin_id BIGINT REFERENCES admins(id) ON DELETE SET NULL,
    prenom VARCHAR(100) NOT NULL,
    type_voyage VARCHAR(100),
    texte TEXT NOT NULL,
    accord_client BOOLEAN NOT NULL DEFAULT FALSE,
    date_accord TIMESTAMPTZ,
    visible BOOLEAN NOT NULL DEFAULT FALSE,
    cree_le TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    modifie_le TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    CHECK (NOT visible OR accord_client)
);
```

La contrainte `CHECK (NOT visible OR accord_client)` empêche la publication d'un témoignage sans accord client. Le processus de création doit demander à l'administrateur de confirmer qu'il détient bien cette autorisation. Conservez la preuve de l'accord selon le processus convenu avec l'agence.

Pour `demandes_devis`, prévoyez notamment les champs du formulaire : nom, e-mail, téléphone, type de voyage, destination, dates ou période souhaitée, nombre d'adultes et d'enfants, budget, message, source, langue, statut et dates de création/modification.

### 4.5 Migrations et travail à deux

Organisation recommandée :

```text
database/
├── migrations/
├── seeds/
└── v2/
```

Règles :

1. Toute modification de structure passe par un fichier de migration SQL versionné.
2. Une migration reçoit un numéro unique et un nom explicite.
3. Ne modifiez jamais une migration déjà partagée et exécutée : créez-en une nouvelle.
4. Coordonnez l'exécution des migrations sur la base commune.
5. Utilisez une table `schema_migrations` pour enregistrer les migrations appliquées.
6. Ne lancez pas de `DROP`, `TRUNCATE` ou suppression massive sans accord explicite.
7. Utilisez des données de test identifiables.
8. Faites une sauvegarde avant toute opération risquée.

La base de développement partagée ne doit pas devenir automatiquement la base de production du client. Prévoyez des environnements distincts pour le développement et la production.

---

## 5. Organisation GitHub à deux

### 5.1 Branches

```text
main
  └── develop
        ├── feature/public-pages
        ├── feature/admin-auth
        ├── feature/testimonials-crud
        ├── feature/quote-form
        ├── feature/database
        ├── feature/translations
        └── feature/responsive
```

- `main` : version stable destinée à la production.
- `develop` : branche d'intégration.
- `feature/...` : branche dédiée à une fonctionnalité.

### 5.2 Cycle de travail

1. Créer une issue GitHub pour chaque tâche.
2. Créer une branche depuis `develop`.
3. Développer et tester localement.
4. Faire des commits explicites.
5. Ouvrir une Pull Request vers `develop`.
6. L'autre développeur relit et teste.
7. Fusionner après validation.
8. Fusionner `develop` vers `main` uniquement pour une version validée.

Exemples de commits :

```text
feat: add homepage hero section
feat: implement admin login
feat: add testimonial management
feat: add quote form
fix: prevent publishing unapproved testimonial
style: improve mobile navigation
chore: add database migration
```

### 5.3 `.gitignore` minimal

```gitignore
/vendor/
/node_modules/
/.env
/storage/logs/*
```

Décidez en équipe si le CSS compilé `public/assets/css/app.css` est versionné ou généré au déploiement. Si le serveur ne compile pas les assets, il faut fournir le CSS compilé au moment du déploiement.

---

## 6. Répartition du travail

Répartition proposée, à ajuster selon les compétences de chacun.

### Développeur 1 — Backend, PostgreSQL et authentification

- Initialisation FlightPHP et configuration.
- Routes et contrôleurs.
- Connexion PDO/PostgreSQL.
- Modèles `Quote`, `Admin` et `Testimonial`.
- Migrations et seeds SQL.
- Traitement et validation du formulaire de devis.
- Authentification, sessions et middleware admin.
- CRUD des témoignages.
- Protection CSRF et sécurité côté serveur.
- Envoi des e-mails et tests backend.

### Développeur 2 — Frontend, intégration et interface admin

- Structure des vues PHP.
- Intégration Tailwind CSS.
- Navigation, footer et composants communs.
- Intégration des huit pages publiques.
- Responsive design et animations.
- Traductions et sélecteur de langue.
- Interface de connexion administrateur.
- Interface de liste, ajout et modification des témoignages.
- Affichage des témoignages publiés sur le site.

### Travail commun

- Définition des routes et des contrats entre contrôleurs et vues.
- Revue de code.
- Validation des migrations PostgreSQL.
- Tests fonctionnels et de sécurité.
- Validation client.
- Déploiement et recette finale.

**Règle :** définissez les noms des routes, les données attendues par les vues et les signatures des méthodes avant de développer en parallèle une même fonctionnalité.

---

# 7. Roadmap détaillée — 20 jours ouvrés

## Semaine 1 — Fondations, architecture et design

**Objectif :** disposer d'un projet fonctionnel, d'une structure claire, d'une connexion PostgreSQL et des premières maquettes intégrées.

### Jour 1 — Cadrage et initialisation

- Relire les contenus fournis par le client.
- Confirmer les huit pages et les fonctionnalités V1, y compris le mini-admin témoignages.
- Créer le dépôt GitHub.
- Définir `main`, `develop` et les règles de Pull Request.
- Initialiser FlightPHP avec Composer.
- Initialiser npm et Tailwind CSS.
- Créer l'arborescence.
- Créer `.env.example` et `.gitignore`.

**Livrable :** projet initialisé et exécutable sur les deux postes.

### Jour 2 — Architecture MVC et conventions

- Définir le point d'entrée `public/index.php`.
- Configurer le chargement de l'application.
- Définir les routes et les contrôleurs.
- Créer le layout public.
- Créer les premiers partials : navigation et footer.
- Définir les conventions de nommage.
- Définir les contrats entre contrôleurs et vues.

**Livrable :** architecture MVC opérationnelle avec une page de test.

### Jour 3 — PostgreSQL et migrations initiales

- Créer le projet PostgreSQL distant de développement.
- Créer les accès des deux développeurs.
- Configurer les variables `.env` sur les deux postes.
- Vérifier PDO et l'extension PostgreSQL de PHP.
- Tester la connexion depuis les deux ordinateurs.
- Définir les tables V1 : services, budgets, demandes, newsletter si retenue, admins et témoignages.
- Créer la table de suivi des migrations.

**Livrable :** les deux développeurs peuvent se connecter à la même base et le schéma initial est défini.

### Jour 4 — Layouts et composants communs

- Finaliser le header et la navigation.
- Créer le footer et le bouton WhatsApp.
- Créer le sélecteur de langue.
- Préparer le layout administrateur distinct du layout public.
- Définir les couleurs, polices et composants réutilisables.
- Préparer l'écran de connexion admin.

**Livrable :** structures publiques et administrateur prêtes à être intégrées.

### Jour 5 — Première intégration et revue

- Intégrer le début de la page d'accueil.
- Vérifier les tailles d'écran principales.
- Ajouter les premières animations utiles.
- Tester le chargement CSS/JS.
- Vérifier le routage et la connexion PostgreSQL.
- Faire une revue d'équipe de fin de semaine.

**Livrable :** socle technique et visuel validé.

---

## Semaine 2 — Intégration du site public et préparation des témoignages

**Objectif :** obtenir les huit pages publiques intégrées en français et afficher les témoignages publiés depuis la base.

### Jour 6 — Accueil

- Intégrer le hero et son visuel principal.
- Présenter la promesse de VELYS.
- Ajouter les sections de découverte des services.
- Ajouter les appels à l'action.
- Prévoir la zone des témoignages.
- Vérifier la hiérarchie visuelle et le responsive.

**Livrable :** page d'accueil intégrée.

### Jour 7 — À propos et services

- Intégrer la philosophie de l'agence.
- Intégrer la présentation des services.
- Prévoir les libellés FR/EN des services.
- Ajouter les visuels et appels à l'action.
- Vérifier la cohérence des composants.

**Livrable :** pages À propos et Services.

### Jour 8 — Des voyages à votre image

- Intégrer les profils ou types de voyages prévus.
- Organiser les sections et les visuels.
- Ajouter les liens vers le formulaire de devis.
- Vérifier le rendu mobile.

**Livrable :** page Voyages.

### Jour 9 — Comment ça marche et Pourquoi VELYS

- Intégrer les étapes de l'accompagnement.
- Présenter les avantages de l'agence.
- Ajouter les éléments graphiques nécessaires.
- Harmoniser les appels à l'action.

**Livrable :** pages Comment ça marche et Pourquoi VELYS.

### Jour 10 — FAQ, Contact et témoignages publics

- Intégrer les questions fréquentes.
- Développer l'interaction d'ouverture/fermeture des réponses.
- Intégrer les coordonnées validées.
- Construire le formulaire de devis côté interface.
- Développer la récupération des témoignages publiés.
- N'afficher que les témoignages avec `visible = TRUE` et `accord_client = TRUE`.
- Vérifier la navigation entre les huit pages.

**Livrable :** huit pages françaises intégrées et zone de témoignages branchée à la base.

---

## Semaine 3 — Backend, espace admin et anglais

**Objectif :** rendre le formulaire de devis, le mini-back-office et le bilinguisme fonctionnels.

### Jour 11 — Modèle de données et formulaire de devis

- Finaliser les champs du formulaire avec le client.
- Créer les migrations des tables nécessaires.
- Créer les modèles `Quote`, `Admin` et `Testimonial`.
- Préparer les insertions avec PDO et requêtes préparées.
- Tester l'enregistrement d'une demande.
- Créer ou préparer le premier compte administrateur par une procédure sécurisée.

**Livrable :** demandes de devis enregistrées et modèles backend prêts.

### Jour 12 — Traitement du formulaire et authentification admin

- Créer `QuoteController.php`.
- Valider les champs côté serveur.
- Vérifier les dates et le nombre de voyageurs.
- Ajouter la protection CSRF.
- Gérer les messages de succès et d'erreur.
- Développer la connexion et la déconnexion admin.
- Utiliser `password_hash()` et `password_verify()`.
- Régénérer l'identifiant de session après connexion.
- Protéger les routes privées avec `AuthMiddleware`.

**Livrable :** formulaire fonctionnel et accès administrateur protégé.

### Jour 13 — CRUD des témoignages

- Développer la liste des témoignages.
- Développer l'ajout et la modification.
- Développer la suppression avec confirmation.
- Ajouter les actions publier/dépublier.
- Bloquer la publication si l'accord client n'est pas confirmé.
- Vérifier les entrées et échapper les sorties.
- Tester les opérations en base.

**Livrable :** gestion des témoignages opérationnelle dans l'espace admin.

### Jour 14 — Internationalisation et e-mails

- Créer les fichiers `fr.php` et `en.php`.
- Développer le service de traduction.
- Ajouter les préfixes de langue dans les routes.
- Développer le sélecteur de langue.
- Intégrer les traductions anglaises des pages.
- Configurer l'envoi des e-mails.
- Créer les modèles de notification et d'accusé de réception.
- Gérer la langue des e-mails selon celle de la demande.

**Livrable :** site bilingue et notifications e-mail fonctionnels.

### Jour 15 — Tests d'intégration et gel fonctionnel

- Tester les insertions et validations des demandes.
- Tester la connexion et la déconnexion admin.
- Tester toutes les actions du CRUD témoignages.
- Vérifier les restrictions de publication.
- Tester le sélecteur de langue sur toutes les pages.
- Ajouter titres, descriptions SEO et balises `hreflang`.
- Vérifier les URLs et les liens internes.
- Geler le périmètre fonctionnel.

**Livrable :** V1 complète, prête pour la stabilisation.

---

## Semaine 4 — Tests, sécurité, corrections et livraison

**Objectif :** livrer un site stable, sécurisé, validé et déployé.

### Jour 16 — Tests fonctionnels complets

- Parcourir toutes les pages en français et en anglais.
- Tester le formulaire avec des données valides et invalides.
- Vérifier les enregistrements PostgreSQL.
- Tester les e-mails.
- Tester WhatsApp et les liens externes.
- Tester la connexion admin et la déconnexion.
- Tester l'accès direct à une URL admin sans session.
- Tester ajout, modification, suppression, publication et dépublication.
- Vérifier qu'un témoignage sans accord ne peut pas être publié.

**Livrable :** rapport de tests et liste des anomalies.

### Jour 17 — Sécurité, SEO et performances

- Vérifier les requêtes préparées PDO.
- Vérifier l'échappement des sorties HTML.
- Vérifier CSRF et validation serveur.
- Vérifier les sessions et cookies sécurisés.
- Vérifier les en-têtes de sécurité.
- Vérifier la protection des routes admin.
- Optimiser les images et ressources.
- Vérifier les métadonnées, URLs et `hreflang`.
- Tester le responsive sur plusieurs appareils.

**Livrable :** version candidate à la livraison.

### Jour 18 — Corrections et validation client

- Corriger les anomalies prioritaires.
- Vérifier les contenus, coordonnées et traductions.
- Faire tester le site par le client.
- Vérifier que le client sait se connecter et gérer les témoignages.
- Recueillir sa validation écrite.
- Vérifier les mentions légales et informations réglementaires fournies par le client.

**Livrable :** version validée pour mise en production.

### Jour 19 — Déploiement

- Configurer l'environnement de production.
- Vérifier la version PHP et les extensions nécessaires.
- Configurer les variables d'environnement.
- Créer/configurer la base de production distincte de la base de développement.
- Configurer les accès de production.
- Pointer le domaine vers l'hébergement.
- Activer HTTPS.
- Déployer les fichiers et les assets compilés.
- Exécuter les migrations de production après sauvegarde.
- Créer le compte administrateur initial de manière sécurisée.
- Tester le site sur le domaine final.

**Livrable :** site accessible en production avec espace admin opérationnel.

### Jour 20 — Vérification finale et remise

- Effectuer une dernière recette sur le domaine final.
- Vérifier les formulaires et les e-mails en production.
- Vérifier les accès administrateur et les permissions.
- Vérifier les sauvegardes.
- Nettoyer les données de test.
- Finaliser le README et les consignes de maintenance.
- Remettre les accès et documents au client par un canal sécurisé.
- Expliquer au client comment ajouter, modifier, publier et dépublier un témoignage.
- Archiver la version livrée dans GitHub.

**Livrable :** VELYS Travel V1 livré et transféré au client.

---

## 8. Configuration Tailwind CSS

Avec Tailwind CSS v4 et son CLI, l'organisation peut rester simple.

`resources/css/input.css` :

```css
@import "tailwindcss";
```

Le CSS compilé est généré dans `public/assets/css/app.css`.

Exemple de scripts npm à adapter à la version installée :

```json
{
  "scripts": {
    "dev": "npx @tailwindcss/cli -i ./resources/css/input.css -o ./public/assets/css/app.css --watch",
    "build": "npx @tailwindcss/cli -i ./resources/css/input.css -o ./public/assets/css/app.css --minify"
  }
}
```

Choisissez en équipe si le CSS compilé est versionné dans Git ou généré au déploiement. Ne mélangez pas les deux stratégies.

---

## 9. Sécurité et qualité

### Sécurité générale

- [ ] Utiliser PDO avec des requêtes préparées.
- [ ] Échapper les données affichées avec `htmlspecialchars`.
- [ ] Valider les données côté serveur.
- [ ] Protéger les formulaires POST avec un jeton CSRF.
- [ ] Ne jamais committer `.env`.
- [ ] Utiliser HTTPS en production.
- [ ] Ne pas afficher les erreurs techniques aux visiteurs en production.
- [ ] Journaliser les erreurs sans enregistrer de secrets.
- [ ] Limiter le spam des formulaires.
- [ ] Restreindre les accès à la base et utiliser SSL.
- [ ] Sauvegarder la base avant les opérations risquées.
- [ ] Ne pas exposer `app/`, `database/`, `storage/` ou `.env` au web.

### Sécurité de l'administration

- [ ] Les mots de passe sont hashés avec `password_hash()`.
- [ ] Les mots de passe sont vérifiés avec `password_verify()`.
- [ ] Aucun mot de passe administrateur par défaut n'est conservé en production.
- [ ] L'identifiant de session est régénéré après connexion.
- [ ] Les cookies de session utilisent `HttpOnly`, `Secure` en HTTPS et `SameSite`.
- [ ] Les routes privées sont protégées côté serveur.
- [ ] Les actions de modification utilisent POST et CSRF.
- [ ] Les témoignages non autorisés ne peuvent pas être publiés.
- [ ] Les erreurs de connexion ne révèlent pas si un e-mail existe.
- [ ] Prévoir une limitation des tentatives de connexion.

---

## 10. Informations à obtenir du client

- [ ] Nom légal et coordonnées de l'agence.
- [ ] Ville, pays et adresse à afficher.
- [ ] Téléphone et numéro WhatsApp.
- [ ] Adresse e-mail de contact et de réception des devis.
- [ ] Horaires, si affichés.
- [ ] Liens des réseaux sociaux.
- [ ] Destinations ou exemples de voyages à mettre en avant.
- [ ] Témoignages authentiques et autorisations de publication.
- [ ] Conditions de réponse aux demandes de devis.
- [ ] Conditions commerciales et de paiement à afficher, si nécessaires.
- [ ] Mentions légales et informations réglementaires applicables.
- [ ] Validation des contenus anglais.
- [ ] Fournisseur et accès d'hébergement/domaine.
- [ ] Informations SMTP ou fournisseur e-mail.
- [ ] Nom et adresse e-mail du premier administrateur.

Ne publiez pas de faux témoignages, de coordonnées provisoires ou de promesses commerciales non validées. L'administrateur initial doit être créé via une procédure contrôlée, pas avec un mot de passe codé en dur dans le dépôt.

---

## 11. Définition de « terminé »

Une fonctionnalité est considérée comme terminée uniquement si :

1. Elle répond au besoin défini.
2. Elle fonctionne sur ordinateur et mobile.
3. Elle ne présente pas d'erreur bloquante.
4. Elle a été testée par son développeur.
5. Elle a été relue par l'autre développeur lorsque cela est pertinent.
6. Elle est fusionnée dans `develop`.
7. Elle ne compromet pas les autres pages ou fonctionnalités.
8. Pour une fonctionnalité admin, les contrôles d'accès et de sécurité ont été testés.

### Jalons

| Échéance | Résultat attendu |
|---|---|
| Fin semaine 1 | Architecture, connexion PostgreSQL et fondations admin |
| Fin semaine 2 | Huit pages françaises et affichage des témoignages |
| Fin semaine 3 | Formulaire, admin témoignages et versions FR/EN |
| Fin semaine 4 | Site testé, sécurisé, validé et déployé |

---

## 12. Risques à surveiller

- **Contenus client tardifs :** demander les coordonnées, images, témoignages, preuves d'accord et traductions dès la première semaine.
- **Base distante partagée :** annoncer les migrations, éviter les suppressions et sauvegarder avant les changements risqués.
- **Sécurité admin sous-estimée :** prévoir authentification, sessions, CSRF et contrôle d'accès dès la conception.
- **Traduction incomplète :** vérifier chaque page et les messages du formulaire dans les deux langues.
- **E-mails :** tester tôt le fournisseur SMTP et la délivrabilité.
- **Dépassement de périmètre :** réserver la gestion dynamique complète, les réservations et les paiements à une phase ultérieure.
- **Déploiement tardif :** demander les informations d'hébergement dès la deuxième semaine.
- **Accord sur les témoignages :** ne publier que les témoignages autorisés par les personnes concernées.

---

## 13. Priorités absolues

Si le délai devient serré, préserver dans cet ordre :

1. Site accessible et navigation complète.
2. Huit pages et contenu validé.
3. Responsive mobile.
4. Formulaire de devis fonctionnel et stockage PostgreSQL.
5. Connexion admin sécurisée et gestion des témoignages.
6. Versions française et anglaise.
7. E-mails et WhatsApp.
8. SEO, animations avancées et optimisations secondaires.

**Principe directeur :** mieux vaut livrer à temps un site complet, fiable et soigné, avec un mini-espace admin réellement utilisable, qu'un site riche en fonctionnalités inachevées.
