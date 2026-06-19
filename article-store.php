<?php
// Traitement de la creation d'un article (reserve aux membres connectes).
require_once(__DIR__ . '/check-session.php');

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('location:index.php');
    exit;
}

require_once(__DIR__ . '/db/connex.php');

foreach ($_POST as $key => $value) {
    $$key = mysqli_real_escape_string($connex, $value);
}

// Validation
if ($titre == '' || $article == '') {
    header('location:article-create.php?msg=1');
    exit;
}

// L'auteur est l'utilisateur connecte (id pris dans la session, donc fiable)
$id_utilisateur = (int)$_SESSION['id'];

$sql = "INSERT INTO forum (titre, article, id_utilisateur)
        VALUES ('$titre', '$article', '$id_utilisateur')";

if (mysqli_query($connex, $sql)) {
    header('location:index.php?succes=1');
    exit;
} else {
    echo "ERREUR: " . mysqli_error($connex);
}
?>
