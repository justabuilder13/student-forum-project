<?php
// Traitement de la suppression d'un article.
// La condition id_utilisateur garantit qu'un membre ne supprime que ses articles.
require_once(__DIR__ . '/check-session.php');

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('location:index.php');
    exit;
}

require_once(__DIR__ . '/db/connex.php');

foreach ($_POST as $key => $value) {
    $$key = mysqli_real_escape_string($connex, $value);
}

$idUtilisateur = (int)$_SESSION['id'];

$sql = "DELETE FROM forum WHERE id = '$id' AND id_utilisateur = '$idUtilisateur'";

if (mysqli_query($connex, $sql)) {
    header('location:index.php?succes=1');
    exit;
} else {
    echo "Error: " . mysqli_error($connex);
}
?>
