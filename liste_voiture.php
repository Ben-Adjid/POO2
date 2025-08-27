<?php
require_once 'voiture.php';

$voiture = new Voiture();
$voitures = $voiture->readAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des voitures</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Liste des voitures</h1>
    <a href="add_voiture.php">Ajouter une voiture</a>
    
    <?php if ($voitures): ?>
        <table>
            <thead>
                <tr>
                    <th>Matricule</th>
                    <th>Couleur</th>
                    <th>Numéro carte grise</th>
                    <th>Année</th>
                    <th>Marque</th>
                    <th>Modèle</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($voitures as $voiture): ?>
                    <tr>
                        <td><?= htmlspecialchars($voiture['matricule']) ?></td>
                        <td><?= htmlspecialchars($voiture['couleur']) ?></td>
                        <td><?= htmlspecialchars($voiture['numcartegrise']) ?></td>
                        <td><?= htmlspecialchars($voiture['annee']) ?></td>
                        <td><?= htmlspecialchars($voiture['marque']) ?></td>
                        <td><?= htmlspecialchars($voiture['modele']) ?></td>
                        <td class="actions">
                            <a href="edit.php?id=<?= $voiture['id'] ?>">Modifier</a>
                            <a href="delete.php?id=<?= $voiture['id'] ?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette voiture ?')">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Aucune voiture trouvée.</p>
    <?php endif; ?>
</body>
</html>