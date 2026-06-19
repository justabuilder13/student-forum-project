<?php
// Page d'inscription (formulaire). Le traitement se fait dans user-store.php.
$msg = null;
if (isset($_GET['msg']) && $_GET['msg'] == 1) {
    $msg = "Tous les champs sont obligatoires.";
} elseif (isset($_GET['msg']) && $_GET['msg'] == 2) {
    $msg = "Ce nom d'utilisateur est deja pris.";
}

$title = "Inscription";
include(__DIR__ . '/header.php');
?>

<h1 class="titre-page">Creer un compte</h1>

<form action="user-store.php" method="post" class="formulaire">
    <?php if ($msg): ?>
        <p class="message message-erreur"><?= $msg ?></p>
    <?php endif; ?>

    <label for="nom">Nom complet</label>
    <input type="text" name="nom" id="nom" required maxlength="100">

    <label for="nom_utilisateur">Nom d'utilisateur</label>
    <input type="text" name="nom_utilisateur" id="nom_utilisateur" required maxlength="50">

    <label for="mot_de_passe">Mot de passe</label>
    <input type="password" name="mot_de_passe" id="mot_de_passe" required>

    <label for="date_naissance">Date de naissance</label>
    <input type="date" name="date_naissance" id="date_naissance" required>

    <input type="submit" value="S'inscrire" class="bouton">
</form>

<p class="lien-secondaire">Deja un compte ? <a href="login.php">Se connecter</a></p>

<?php include(__DIR__ . '/footer.php'); ?>
