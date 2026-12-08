# Velys

Site web d'une agence de voyage à l'international : découvrir des destinations, consulter les offres et réserver son voyage.

## Stack technique

- **Backend** : PHP avec [FlightPHP](https://docs.flightphp.com/) (architecture MVC)
- **Frontend** : HTML, CSS, JavaScript
- **Base de données** : PostgreSQL

## Prérequis

- PHP 8.2 ou plus, avec l'extension `pdo_pgsql` (`sudo apt install php-pgsql`)
- [Composer](https://getcomposer.org/)
- PostgreSQL 15 ou plus
- Git

## Installation

```bash
# 1. Cloner le projet
git clone <url-du-depot>
cd ProjetVELYS

# 2. Installer les dépendances PHP
composer install

# 3. Créer le fichier de configuration local
cp app/config/config_sample.php app/config/config.php
# puis modifier config.php avec vos identifiants PostgreSQL

# 4. Créer la base de données
sudo -u postgres psql -c "CREATE USER velys WITH PASSWORD 'votre_mot_de_passe';"
sudo -u postgres psql -c "CREATE DATABASE velys OWNER velys;"
psql -U velys -d velys -f database/schema.sql

# 5. Lancer le serveur de développement
php -S localhost:8000 -t public
```

Le site est ensuite accessible sur http://localhost:8000.

## Structure du projet

```
app/
├── config/        Configuration et routes
├── controllers/   Logique des pages
├── models/        Accès à la base de données
├── views/         Pages HTML (templates)
├── middlewares/   Filtres appliqués aux requêtes
└── utils/         Fonctions utilitaires
public/            Point d'entrée (index.php) et assets (css, js, img)
database/          Scripts SQL (schema.sql)
```

## Travail en équipe

- Ne jamais commiter `vendor/` ni `app/config/config.php`
- Une branche par fonctionnalité, puis une pull request vers `main`
- Après un `git pull`, lancer `composer install` si `composer.lock` a changé