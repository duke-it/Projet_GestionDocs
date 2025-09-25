<?php
$host = "localhost";
$user = "root";       // Par défaut sur WAMP ou XAMPP
$pass = "";           // Mot de passe par défaut
$db   = "mon_projet"; // Nom de la base

// Connexion MySQLi
$conn = new mysqli($host, $user, $pass, $db);

// Vérification de la connexion
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}
?>
