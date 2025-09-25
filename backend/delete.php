<?php
session_start();
require 'config.php';

if (!isset($_SESSION["user_id"])) {
    die("Accès refusé.");
}

if (isset($_GET["id"])) {
    $file_id = intval($_GET["id"]);
    $user_id = $_SESSION["user_id"];

    // Récupérer le fichier
    $sql = "SELECT * FROM files WHERE id = :id AND user_id = :user_id LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id' => $file_id,
        ':user_id' => $user_id
    ]);
    $file = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($file) {
        // Supprimer du disque
        if (file_exists($file["filepath"])) {
            unlink($file["filepath"]);
        }

        // Supprimer de la base
        $sql = "DELETE FROM files WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $file_id]);

        echo "Fichier supprimé.";
    } else {
        echo "Fichier introuvable.";
    }
}
?>
