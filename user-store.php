<?php
// Traitement de l'inscription : validation, verification d'unicite,
// hachage du mot de passe (salage + cryptage) puis insertion.

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('location:index.php');
    exit;
}

require_once(__DIR__ . '/db/connex.php');

foreach ($_POST as $key => $value) {
    $$key = mysqli_real_escape_string($connex, $value);
}

// Validation : tous les champs obligatoires
if ($nom == '' || $nom_utilisateur == '' || $mot_de_passe == '' || $date_naissance == '') {
    header('location:user-create.php?msg=1');
    exit;
}

// Verifier que le nom d'utilisateur n'existe pas deja
$sql = "SELECT id FROM utilisateur WHERE nom_utilisateur = '$nom_utilisateur'";
$result = mysqli_query($connex, $sql);
if (mysqli_num_rows($result) > 0) {
    header('location:user-create.php?msg=2');
    exit;
}

// Hacher le mot de passe (password_hash applique le salage automatiquement)
$mot_de_passe = password_hash($mot_de_passe, PASSWORD_BCRYPT, ['cost' => 10]);

$sql = "INSERT INTO utilisateur (nom, nom_utilisateur, mot_de_passe, date_naissance)
        VALUES ('$nom', '$nom_utilisateur', '$mot_de_passe', '$date_naissance')";

if (mysqli_query($connex, $sql)) {
    header('location:login.php?inscrit=1');
    exit;
} else {
    echo "ERREUR: " . mysqli_error($connex);
}
?>
