<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('location:login.php');
    exit;
}

require_once(__DIR__ . '/db/connex.php');

// Recuperer et securiser les champs du formulaire
foreach ($_POST as $key => $value) {
    $$key = mysqli_real_escape_string($connex, $value);
}

// 1. Chercher l'utilisateur
$sql = "SELECT * FROM utilisateur WHERE nom_utilisateur = '$nom_utilisateur'";
$result = mysqli_query($connex, $sql);

// 2. Verifier qu'il existe (exactement un)
$count = mysqli_num_rows($result);
if ($count == 1) {

    // 3. Verifier le mot de passe hache
    $utilisateur  = mysqli_fetch_array($result, MYSQLI_ASSOC);
    $motDePasseBD = $utilisateur['mot_de_passe'];

    if (password_verify($mot_de_passe, $motDePasseBD)) {
        // 4. Ouvrir la session et rediriger
        session_regenerate_id();
        $_SESSION['id']          = $utilisateur['id'];
        $_SESSION['nom']         = $utilisateur['nom'];
        $_SESSION['fingerPrint'] = md5($_SERVER['HTTP_USER_AGENT'] . $_SERVER['REMOTE_ADDR']);
        header('location:index.php');
        exit;
    } else {
        header('location:login.php?msg=2');
        exit;
    }

} else {
    header('location:login.php?msg=1');
    exit;
}
?>
