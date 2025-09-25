<?php
session_start();
require 'config.php';

// Vérifie si l’utilisateur est connecté
if (!isset($_SESSION["user_id"])) {
    die("Accès refusé.");
}

$user_id = $_SESSION["user_id"];

$sql = "SELECT * FROM files WHERE user_id = :user_id ORDER BY uploaded_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([':user_id' => $user_id]);
$files = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes fichiers</title>
</head>
<body>
    <h2>Mes fichiers</h2>
    <ul>
        <?php foreach ($files as $file): ?>
            <li>
                <?= htmlspecialchars($file["filename"]) ?> 
                (<a href="<?= $file["filepath"] ?>" target="_blank">Ouvrir</a>) 
                | <a href="delete.php?id=<?= $file["id"] ?>">Supprimer</a>
            </li>
        <?php endforeach; ?>
    </ul>
    <a href="logout.php">Déconnexion</a>
</body>
</html>
