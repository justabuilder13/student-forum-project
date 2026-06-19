<?php
// Formulaire de creation d'un article (reserve aux membres connectes).
require_once(__DIR__ . '/check-session.php');

$title = "Nouvel article";
include(__DIR__ . '/header.php');
?>

<h1 class="titre-page">Nouvel article</h1>

<?php if (isset($_GET['msg']) && $_GET['msg'] == 1): ?>
    <p class="message message-erreur">Le titre et le contenu sont obligatoires.</p>
<?php endif; ?>

<form action="article-store.php" method="post" class="formulaire">
    <label for="titre">Titre</label>
    <input type="text" name="titre" id="titre" required maxlength="150">

    <label for="article">Contenu</label>
    <textarea name="article" id="article" rows="8" required></textarea>

    <input type="submit" value="Publier" class="bouton">
</form>

<?php include(__DIR__ . '/footer.php'); ?>
