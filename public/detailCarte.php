<?php
$nomSite = "Cyberpunk-TCG";
$titre = 'Détail - Ma médiathèque';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

require_once __DIR__ . '/../src/donnees.php';

// La recherche sera ajoutée à l’étape suivante.
require __DIR__ . '/../includes/header.php';
?>
<main>
    <h1>Fiche détaillée</h1>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>