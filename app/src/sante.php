<?php
declare(strict_types=1);

/*
 * Point de contrôle pour les scripts de vérification (check.sh) et la CI.
 * 200 et "OK" si la base répond et que la table contacts est lisible.
 * 503 et "KO" dans tous les autres cas, sans détail technique.
 */

require __DIR__ . '/inc/connexion.php';

header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: no-store');

try {
    $pdo = connexion();
    $nombre = (int) $pdo->query('SELECT COUNT(*) FROM contacts')->fetchColumn();
    http_response_code(200);
    echo "OK contacts=$nombre\n";
} catch (Throwable $exception) {
    error_log('[r-fil] sante.php : ' . $exception->getMessage());
    http_response_code(503);
    echo "KO\n";
}
