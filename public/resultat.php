<?php
$nom = $_POST['nom'] ?? '';
$nom = strtoupper($nom);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat</title>
</head>
<body>
    <p id="resultat"><?= htmlspecialchars($nom) ?></p>
</body>
</html>