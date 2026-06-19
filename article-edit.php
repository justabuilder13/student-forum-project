<?php
// Formulaire de modification d'un article.
// Un membre ne peut modifier que ses propres articles.
require_once(__DIR__ . '/check-session.php');

if (isset($_GET['id']) && $_GET['id'] != null) {
    require_once(__DIR__ . '/db/connex.php');
    $id = (int)$_GET['id'];

    $sql = "SELECT * FROM forum WHERE id = $id";
    $result = mysqli_query($connex, $sql);
    $count = mysqli_num_rows($result);

    if ($count == 1) {
        $article = mysqli_fetch_array($result, MYSQLI_ASSOC);

        // Verifier que l'article appartient bien a l'utilisateur connecte
        if ($article['id_utilisateur'] != $_SESSION['id']) {
            header('location:index.php');
            exit;
        }
    } else {
        header('location:index.php');
        exit;
    }
} else {
    header('location:index.php');
    exit;
}

$title = "Modifier l'article";
include(__DIR__ . '/header.php');
?>

<h1 class="titre-page">Modifier l'article</h1>

<?php if (isset($_GET['msg']) && $_GET['msg'] == 1): ?>
    <p class="message message-erreur">Le titre et le contenu sont obligatoires.</p>
<?php endif; ?>

<form action="article-update.php" method="post" class="formulaire">
    <input type="hidden" name="id" value="<?= $article['id'] ?>">

    <label for="titre">Titre</label>
    <input type="text" name="titre" id="titre" value="<?= htmlspecialchars($article['titre']) ?>" required maxlength="150">

    <label for="article">Contenu</label>
    <textarea name="article" id="article" rows="8" required><?= htmlspecialchars($article['article']) ?></textarea>

    <input type="submit" value="Enregistrer les modifications" class="bouton">
</form>

<p class="lien-secondaire"><a href="index.php">Annuler</a></p>

<?php include(__DIR__ . '/footer.php'); ?>
