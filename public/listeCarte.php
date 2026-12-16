<?php
$nomSite = "Cyberpunk-TCG";
$titrePage = "Liste des cartes";

$categories = ["Carte", "Pack d'emarage", "Kit deck"];
$categories[] = "Booster";

require_once __DIR__ . '/../src/donnees.php';


require __DIR__ . '/../includes/header.php';
?>

<h1><?= $titrePage ?></h1>

<table class="tableau-livres">
    <thead>
        <tr>
            <th>Nom</th>
            <th>Type</th>
            <th>Disponibilité</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($cartes as $carte): ?>
            <tr>
                <td><?= htmlspecialchars($carte['nom']) ?></td>
                <td><?= htmlspecialchars($carte['type']) ?></td>
                <td><?= $carte['disponibilite'] ? 'Disponible' : 'Indisponible' ?></td>
                <td><a href="detailCarte.php?id=<?= $carte['id'] ?>">Voir le détail</a></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../includes/footer.php'; ?>