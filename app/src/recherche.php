<?php
declare(strict_types=1);

/*
 * Recherche de contacts par nom.
 * ATTENTION : cette page contient volontairement une injection SQL.
 * Elle sert de support au fichier 18 du parcours CP8. Ne pas réutiliser ce code.
 */

require __DIR__ . '/inc/connexion.php';

$q = (string) ($_GET['q'] ?? '');
$resultats = [];
$erreur = false;

try {
    $pdo = connexion();
    // Faille : la saisie est concaténée directement dans la requête SQL
    $sql = "SELECT id, nom, prenom, email, ville FROM contacts WHERE nom LIKE '%" . $q . "%' ORDER BY nom, prenom";
    $resultats = $pdo->query($sql)->fetchAll();
} catch (Throwable $exception) {
    error_log('[r-fil] recherche.php : ' . $exception->getMessage());
    http_response_code(503);
    $erreur = true;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recherche de contacts - R-FIL</title>
</head>
<body>
<header>
    <h1>Recherche de contacts</h1>
    <p><a href="index.php">Retour à l'annuaire</a></p>
</header>
<main>
    <form action="recherche.php" method="get" role="search">
        <label for="q">Rechercher un contact par nom</label>
        <input type="search" id="q" name="q" maxlength="100" value="<?= e($q) ?>">
        <button type="submit">Rechercher</button>
    </form>

<?php if ($erreur): ?>
    <p role="alert">Service momentanément indisponible. Merci de réessayer plus tard.</p>
<?php elseif (count($resultats) === 0): ?>
    <p>Aucun contact trouvé.</p>
<?php else: ?>
    <table>
        <caption><?= count($resultats) ?> résultat(s) pour « <?= e($q) ?> »</caption>
        <thead>
            <tr>
                <th scope="col">Nom</th>
                <th scope="col">Prénom</th>
                <th scope="col">Courriel</th>
                <th scope="col">Ville</th>
            </tr>
        </thead>
        <tbody>
<?php foreach ($resultats as $contact): ?>
            <tr>
                <td><?= e((string) $contact['nom']) ?></td>
                <td><?= e((string) $contact['prenom']) ?></td>
                <td><?= e((string) $contact['email']) ?></td>
                <td><?= e((string) $contact['ville']) ?></td>
            </tr>
<?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
</main>
<?= pied_de_page() ?>
</body>
</html>
