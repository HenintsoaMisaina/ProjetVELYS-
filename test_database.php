
<?php

require __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__, '.env.local');
$dotenv->load();

try {
    $config = require __DIR__ . '/app/config/database.php';

    $pdo = new PDO(
        $config['dsn'],
        $config['user'],
        $config['password'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]
    );

    $result = $pdo->query(
        'SELECT current_database(), current_user, version()'
    )->fetch(PDO::FETCH_ASSOC);

    echo "CONNEXION REUSSIE !\n";
    echo "Base : " . $result['current_database'] . "\n";
    echo "Utilisateur : " . $result['current_user'] . "\n";
    echo "Version : " . $result['version'] . "\n";

} catch (Throwable $e) {
    echo "ERREUR DE CONNEXION : " . $e->getMessage() . "\n";
}
