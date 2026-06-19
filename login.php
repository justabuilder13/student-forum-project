<?php
// Page de connexion (formulaire). Le traitement se fait dans auth.php.
$msg = null;
if (isset($_GET['msg']) && $_GET['msg'] == 1) {
    $msg = "Verifie ton nom d'utilisateur.";
} elseif (isset($_GET['msg']) && $_GET['msg'] == 2) {
    $msg = "Verifie ton mot de passe.";
}
$succes = isset($_GET['inscrit']) ? "Compte cree avec succes. Tu peux te connecter." : null;

$title = "Connexion";
include(__DIR__ . '/header.php');
?>

<h1 class="titre-page">Connexion</h1>

<?php if ($succes): ?>
    <p class="message message-succes"><?= $succes ?></p>
<?php endif; ?>

<form action="auth.php" method="post" class="formulaire">
    <?php if ($msg): ?>
        <p class="message message-erreur"><?= $msg ?></p>
    <?php endif; ?>

    <label for="nom_utilisateur">Nom d'utilisateur</label>
    <input type="text" name="nom_utilisateur" id="nom_utilisateur" required>

    <label for="mot_de_passe">Mot de passe</label>
    <input type="password" name="mot_de_passe" id="mot_de_passe" required>

    <input type="submit" value="Se connecter" class="bouton">
</form>

<p class="lien-secondaire">Pas encore de compte ? <a href="user-create.php">Creer un compte</a></p>

<?php include(__DIR__ . '/footer.php'); ?>
