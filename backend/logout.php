<?php
session_start();

// Détruit toutes les variables de session
session_unset();
session_destroy();

// Redirection vers la page de connexion
header("Location: login.php");
exit();
?>
