<?php
require_once 'modele.php';

header('Content-Type: application/json');

if (isset($_GET['marque_id'])) {
    $modele = new Modele();
    $modeles = $modele->getByMarque($_GET['marque_id']);
    echo json_encode($modeles);
} else {
    echo json_encode([]);
}