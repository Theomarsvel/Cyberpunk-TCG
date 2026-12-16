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
<main>
    <h1>Fiche détaillée</h1>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>