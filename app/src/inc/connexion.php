<?php
declare(strict_types=1);

/**
 * Ouvre une connexion PDO vers la base MariaDB.
 * Les paramètres viennent des variables d'environnement fixées par compose.yaml.
 *
 * @throws RuntimeException si une variable est absente
 * @throws PDOException si la base est injoignable ou refuse la connexion
 */
function connexion(): PDO
{
    $parametres = [];
    foreach (['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASSWORD'] as $nom) {
        $valeur = getenv($nom);
        if ($valeur === false || $valeur === '') {
            throw new RuntimeException("Variable d'environnement absente : $nom");
        }
        $parametres[$nom] = $valeur;
    }

    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=utf8mb4',
        $parametres['DB_HOST'],
        $parametres['DB_NAME']
    );

    return new PDO($dsn, $parametres['DB_USER'], $parametres['DB_PASSWORD'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_TIMEOUT => 3,
    ]);
}

/**
 * Échappe une valeur pour l'afficher dans du HTML.
 */
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Pied de page commun : environnement et version livrée.
 */
function pied_de_page(): string
{
    $env = getenv('APP_ENV') ?: 'inconnu';
    $version = getenv('APP_VERSION') ?: 'inconnue';
    return '<footer><p>Environnement : ' . e($env) . ' - Version : ' . e($version) . '</p></footer>';
}
