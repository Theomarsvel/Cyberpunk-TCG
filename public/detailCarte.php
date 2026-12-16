<?php
$nomSite = "Cyberpunk-TCG";
$titre = 'Détail - Cyberpunk-TCG';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

require_once __DIR__ . '/../src/donnees.php';

require_once __DIR__ . '/../src/fonctions.php';

$element = null;
if ($id !== false && $id !== null && $id > 0) {
    $element = rechercherParId($cartes, $id);
}
// La recherche sera ajoutée à l’étape suivante.
require __DIR__ . '/../includes/header.php';
?>
<main class="fiche-livre">
    <?php if ($element === null): ?>
        <p>Élément introuvable.</p>
    <?php else: ?>
        <section class="carte-livre">
            <h1><?= htmlspecialchars($element['nom']) ?></h1>
            <p>Type : <?= htmlspecialchars($element['type']) ?></p>
            <p>Disponibilité : <?= $element['disponibilite'] ? 'Disponible' : 'Indisponible' ?></p>
        </section>
    <?php endif; ?>
    <p><a href="listeCarte.php">Retour à la liste</a></p>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>