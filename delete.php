<?php
require_once 'voiture.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $voiture = new Voiture();
    
    // Vérifier si la voiture existe avant de supprimer
    $existingVoiture = $voiture->readById($id);
    
    if ($existingVoiture) {
        if ($voiture->delete($id)) {
            $_SESSION['message'] = "Voiture supprimée avec succès";
        } else {
            $_SESSION['error'] = "Erreur lors de la suppression de la voiture";
        }
    } else {
        $_SESSION['error'] = "Voiture introuvable";
    }
}

header("Location: liste_voiture.php");
exit();