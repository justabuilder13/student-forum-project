<?php

// =========================================================
// Connexion a la base de donnees (style du cours)
// Ajuste l'utilisateur / le mot de passe selon ta machine.
// =========================================================

$connex = mysqli_connect("localhost", "root", "admin", "forum_maisonneuve", 3306);

if (mysqli_connect_errno()) {
    echo "Echec de la connexion a la base de donnees: " . mysqli_connect_error();
    exit;
}

mysqli_set_charset($connex, "utf8mb4");

?>
