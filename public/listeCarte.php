<?php
$nomSite = "Cyberpunk-TCG";
$titrePage = "Liste des cartes";

$categories = ["Carte", "Pack d'emarage", "Kit deck"];
$categories[] = "Booster";


$cartes[1]['disponibilite'] = false;
$cartes[0]['cout'] = "5 edits";
require_once __DIR__ . '/../src/donnees.php';


require __DIR__ . '/../includes/header.php';
?>

<h1><?= $titrePage ?></h1>

<table>
    <thead>
        <tr>
            <th>Nom</th>
            <th>Type</th>
            <th>Disponibilité</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($cartes as $carte): ?>
            <tr>
                <td><?= htmlspecialchars($carte['nom']) ?></td>
                <td><?= htmlspecialchars($carte['type']) ?></td>
                <td><?= $carte['disponibilite'] ? 'Disponible' : 'Indisponible' ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../includes/footer.php'; ?>