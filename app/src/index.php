<?php
declare(strict_types=1);

require __DIR__ . '/inc/connexion.php';

$contacts = [];
$erreur = false;

try {
    $pdo = connexion();
    $contacts = $pdo
        ->query('SELECT id, nom, prenom, email, ville FROM contacts ORDER BY nom, prenom')
        ->fetchAll();
} catch (Throwable $exception) {
    // Le détail technique va dans le journal du conteneur, jamais dans la page
    error_log('[r-fil] index.php : ' . $exception->getMessage());
    http_response_code(503);
    $erreur = true;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Annuaire des contacts - R-FIL</title>
</head>
<body>
<header>
    <h1>Annuaire des contacts</h1>
</header>
<main>
<?php if ($erreur): ?>
    <p role="alert">Service momentanément indisponible. Merci de réessayer plus tard.</p>
<?php else: ?>
    <form action="recherche.php" method="get" role="search">
        <label for="q">Rechercher un contact par nom</label>
        <input type="search" id="q" name="q" maxlength="100">
        <button type="submit">Rechercher</button>
    </form>

    <table>
        <caption><?= count($contacts) ?> contact(s) enregistré(s)</caption>
        <thead>
            <tr>
                <th scope="col">Nom</th>
                <th scope="col">Prénom</th>
                <th scope="col">Courriel</th>
                <th scope="col">Ville</th>
            </tr>
        </thead>
        <tbody>
<?php foreach ($contacts as $contact): ?>
            <tr>
                <td><?= e($contact['nom']) ?></td>
                <td><?= e($contact['prenom']) ?></td>
                <td><?= e($contact['email']) ?></td>
                <td><?= e($contact['ville']) ?></td>
            </tr>
<?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
</main>
<?= pied_de_page() ?>
</body>
</html>
