<?php

declare(strict_types=1);

/**
 * Configuration de la connexion PostgreSQL à Neon.
 * Les identifiants sont récupérés depuis .env.local.
 */

// 1. Récupérer l'URL de connexion Neon
$databaseUrl = $_ENV['DATABASE_URL'] ?? '';

if ($databaseUrl === '') {
    throw new RuntimeException(
        'DATABASE_URL est introuvable. Vérifie ton fichier .env.local.'
    );
}

// 2. Analyser l'URL de connexion
$parts = parse_url($databaseUrl);

if (
    $parts === false ||
    empty($parts['host']) ||
    empty($parts['user']) ||
    !isset($parts['pass']) ||
    empty($parts['path'])
) {
    throw new RuntimeException(
        'La variable DATABASE_URL ne contient pas une URL PostgreSQL valide.'
    );
}

// 3. Récupérer les paramètres de connexion
$host = $parts['host'];
$port = $parts['port'] ?? 5432;
$database = rawurldecode(ltrim($parts['path'], '/'));
$user = rawurldecode($parts['user']);
$password = rawurldecode($parts['pass']);

// 4. Récupérer les paramètres SSL
$query = [];
parse_str($parts['query'] ?? '', $query);

$sslmode = $query['sslmode'] ?? 'require';

// Neon nécessite une connexion sécurisée
if (!in_array($sslmode, ['disable', 'require', 'verify-ca', 'verify-full'], true)) {
    throw new RuntimeException(
        'Mode SSL PostgreSQL non autorisé.'
    );
}

// 5. Construire le DSN PostgreSQL
$dsn = sprintf(
    'pgsql:host=%s;port=%d;dbname=%s;sslmode=%s',
    $host,
    $port,
    $database,
    $sslmode
);

// Ajouter le channel binding s'il est présent dans l'URL
if (isset($query['channel_binding'])) {
    if (!in_array($query['channel_binding'], ['disable', 'prefer', 'require'], true)) {
        throw new RuntimeException('Paramètre channel_binding invalide.');
    }

    $dsn .= ';channel_binding=' . $query['channel_binding'];
}

// 6. Retourner la configuration
return [
    'dsn' => $dsn,
    'user' => $user,
    'password' => $password,
];
